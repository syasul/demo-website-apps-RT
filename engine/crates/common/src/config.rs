use serde::Deserialize;

#[derive(Debug, Clone, Deserialize)]
pub struct EngineConfig {
    pub engine_port: u16,
    pub redis_url: String,
    pub laravel_internal_url: String,
    pub internal_hmac_secret: String,
    pub midtrans_server_key: Option<String>,
    pub xendit_webhook_token: Option<String>,
}

impl EngineConfig {
    pub fn from_env() -> Result<Self, String> {
        let engine_port = std::env::var("ENGINE_PORT")
            .unwrap_or_else(|_| "8081".to_string())
            .parse::<u16>()
            .map_err(|e| format!("Invalid ENGINE_PORT: {e}"))?;

        let redis_url = std::env::var("REDIS_URL")
            .unwrap_or_else(|_| "redis://redis:6379".to_string());

        let laravel_internal_url = std::env::var("LARAVEL_INTERNAL_URL")
            .unwrap_or_else(|_| "http://nginx/api/v1".to_string());

        let internal_hmac_secret = std::env::var("INTERNAL_HMAC_SECRET")
            .map_err(|_| "INTERNAL_HMAC_SECRET is required".to_string())?;

        Ok(Self {
            engine_port,
            redis_url,
            laravel_internal_url,
            internal_hmac_secret,
            midtrans_server_key: std::env::var("MIDTRANS_SERVER_KEY").ok(),
            xendit_webhook_token: std::env::var("XENDIT_WEBHOOK_TOKEN").ok(),
        })
    }
}
