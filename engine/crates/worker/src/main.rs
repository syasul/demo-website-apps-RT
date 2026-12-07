use common::{config::EngineConfig, telemetry::init_tracing};
use notify::{dispatch, NotificationJob};

#[tokio::main]
async fn main() -> anyhow::Result<()> {
    init_tracing();

    let config = EngineConfig::from_env().map_err(|e| anyhow::anyhow!("Config error: {e}"))?;
    let client = redis::Client::open(config.redis_url.as_str())?;
    let mut conn = client.get_multiplexed_async_connection().await?;

    tracing::info!("rt-engine worker connected to Redis, waiting for notification jobs");

    loop {
        let result: Option<(String, String)> = redis::cmd("BLPOP")
            .arg("notifications:queue")
            .arg(5)
            .query_async(&mut conn)
            .await?;

        if let Some((_key, payload)) = result {
            match serde_json::from_str::<NotificationJob>(&payload) {
                Ok(job) => {
                    if let Err(err) = dispatch(&job).await {
                        tracing::error!(?err, "Notification dispatch failed");
                    }
                }
                Err(err) => tracing::warn!(?err, "Invalid notification job payload"),
            }
        }
    }
}
