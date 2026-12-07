use axum::{
    body::Bytes,
    extract::State,
    http::{HeaderMap, StatusCode},
    routing::{get, post},
    Json, Router,
};
use chrono::Utc;
use common::{
    config::EngineConfig,
    hmac_auth::{sign_payload, verify_signature},
    telemetry::init_tracing,
};
use pdf::{render_letter_pdf, LetterRenderInput};
use serde_json::{json, Value};
use sha2::{Digest, Sha512};
use std::{net::SocketAddr, sync::Arc};
use tower_http::{limit::RequestBodyLimitLayer, trace::TraceLayer};
use uuid::Uuid;

#[derive(Clone)]
struct AppState {
    config: Arc<EngineConfig>,
    http: reqwest::Client,
    redis: redis::Client,
}

#[tokio::main]
async fn main() -> anyhow::Result<()> {
    init_tracing();

    let config = Arc::new(
        EngineConfig::from_env().map_err(|e| anyhow::anyhow!("Config error: {e}"))?,
    );
    let port = config.engine_port;
    let redis_client = redis::Client::open(config.redis_url.as_str())?;
    let state = AppState {
        config,
        http: reqwest::Client::new(),
        redis: redis_client,
    };

    let app = Router::new()
        .route("/healthz", get(healthz))
        .route("/readyz", get(healthz))
        .route("/v1/letters/render", post(render_letter))
        .route("/webhooks/midtrans", post(midtrans_webhook))
        .route("/webhooks/xendit", post(xendit_webhook))
        .layer(RequestBodyLimitLayer::new(10 * 1024 * 1024))
        .layer(TraceLayer::new_for_http())
        .with_state(state);

    let addr = SocketAddr::from(([0, 0, 0, 0], port));
    tracing::info!(%addr, "rt-engine API listening");

    let listener = tokio::net::TcpListener::bind(addr).await?;
    axum::serve(listener, app)
        .with_graceful_shutdown(shutdown_signal())
        .await?;

    Ok(())
}

async fn healthz() -> Json<Value> {
    Json(json!({ "status": "ok", "service": "rt-engine" }))
}

async fn render_letter(
    State(state): State<AppState>,
    headers: HeaderMap,
    body: Bytes,
) -> Result<Json<Value>, (StatusCode, Json<Value>)> {
    let ts = headers
        .get("X-Timestamp")
        .and_then(|v| v.to_str().ok())
        .and_then(|v| v.parse::<i64>().ok())
        .ok_or_else(|| unauthorized("Missing or invalid X-Timestamp"))?;

    let nonce = headers
        .get("X-Nonce")
        .and_then(|v| v.to_str().ok())
        .ok_or_else(|| unauthorized("Missing X-Nonce"))?;

    let sig = headers
        .get("X-Signature")
        .and_then(|v| v.to_str().ok())
        .ok_or_else(|| unauthorized("Missing X-Signature"))?;

    verify_signature(&state.config.internal_hmac_secret, ts, nonce, &body, sig)
        .map_err(unauthorized)?;

    // Anti-replay nonce check in Redis (TTL 300s)
    if let Ok(mut conn) = state.redis.get_multiplexed_async_connection().await {
        let key = format!("rt_engine:nonce:{nonce}");
        let inserted: bool = redis::cmd("SET")
            .arg(&key)
            .arg(1)
            .arg("NX")
            .arg("EX")
            .arg(300)
            .query_async(&mut conn)
            .await
            .unwrap_or(false);

        if !inserted {
            return Err(unauthorized("Replay attack detected: nonce already used"));
        }
    }

    let input: LetterRenderInput = serde_json::from_slice(&body)
        .map_err(|e| (StatusCode::BAD_REQUEST, Json(json!({ "error": e.to_string() }))))?;

    let output = render_letter_pdf(&input)
        .map_err(|e| (StatusCode::INTERNAL_SERVER_ERROR, Json(json!({ "error": e.to_string() }))))?;

    Ok(Json(json!({
        "success": true,
        "sha256": output.sha256,
        "pdf_size": output.pdf_base64_or_bytes.len(),
        "qr_svg": output.qr_svg,
    })))
}

async fn midtrans_webhook(
    State(state): State<AppState>,
    Json(payload): Json<Value>,
) -> Result<Json<Value>, (StatusCode, Json<Value>)> {
    let order_id = payload.get("order_id").and_then(|v| v.as_str()).unwrap_or_default();
    let status_code = payload.get("status_code").and_then(|v| v.as_str()).unwrap_or_default();
    let gross_amount = payload.get("gross_amount").and_then(|v| v.as_str()).unwrap_or_default();
    let signature_key = payload.get("signature_key").and_then(|v| v.as_str()).unwrap_or_default();

    if let Some(server_key) = &state.config.midtrans_server_key {
        let raw = format!("{order_id}{status_code}{gross_amount}{server_key}");
        let expected = hex::encode(Sha512::digest(raw.as_bytes()));
        if expected != signature_key {
            return Err(unauthorized("Invalid Midtrans signature"));
        }
    }

    tracing::info!(%order_id, %status_code, "Verified Midtrans webhook");
    forward_to_laravel(&state, json!({
        "gateway_ref": order_id,
        "invoice_id": order_id,
        "method": "qris",
        "amount": gross_amount.parse::<f64>().unwrap_or(0.0) as u64,
        "status": if status_code == "200" { "paid" } else { "failed" },
        "raw_payload": payload,
    })).await;

    Ok(Json(json!({ "received": true, "order_id": order_id })))
}

async fn xendit_webhook(
    State(state): State<AppState>,
    headers: HeaderMap,
    Json(payload): Json<Value>,
) -> Result<Json<Value>, (StatusCode, Json<Value>)> {
    if let Some(expected_token) = &state.config.xendit_webhook_token {
        let provided = headers
            .get("x-callback-token")
            .and_then(|v| v.to_str().ok())
            .unwrap_or_default();
        if provided != expected_token {
            return Err(unauthorized("Invalid Xendit callback token"));
        }
    }

    tracing::info!(?payload, "Verified Xendit webhook");
    Ok(Json(json!({ "received": true })))
}

fn unauthorized(msg: &str) -> (StatusCode, Json<Value>) {
    (StatusCode::UNAUTHORIZED, Json(json!({ "error": msg })))
}

async fn forward_to_laravel(state: &AppState, payload: Value) {
    let body = serde_json::to_vec(&payload).unwrap_or_default();
    let ts = Utc::now().timestamp();
    let nonce = Uuid::now_v7().to_string();
    let sig = sign_payload(&state.config.internal_hmac_secret, ts, &nonce, &body);
    let url = format!("{}/webhooks/payment", state.config.laravel_internal_url.trim_end_matches('/'));

    if let Err(err) = state
        .http
        .post(&url)
        .header("X-Timestamp", ts.to_string())
        .header("X-Nonce", nonce)
        .header("X-Signature", sig)
        .header("Content-Type", "application/json")
        .body(body)
        .send()
        .await
    {
        tracing::error!(?err, %url, "Failed forwarding payment webhook to Laravel");
    }
}

async fn shutdown_signal() {
    let _ = tokio::signal::ctrl_c().await;
    tracing::info!("Shutting down rt-engine API gracefully");
}
