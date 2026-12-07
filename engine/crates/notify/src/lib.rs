use serde::{Deserialize, Serialize};

#[derive(Debug, Clone, Deserialize, Serialize)]
#[serde(rename_all = "snake_case")]
pub enum NotificationChannel {
    Fcm,
    Whatsapp,
    Email,
}

#[derive(Debug, Clone, Deserialize, Serialize)]
pub struct NotificationJob {
    pub idempotency_key: String,
    pub tenant_id: String,
    pub channel: NotificationChannel,
    pub recipient: String,
    pub title: String,
    pub body: String,
}

/// Dispatches a notification job. Concrete providers (FCM v1, WA Gateway, SMTP)
/// plug into this dispatcher.
pub async fn dispatch(job: &NotificationJob) -> anyhow::Result<()> {
    tracing::info!(
        idempotency_key = %job.idempotency_key,
        tenant_id = %job.tenant_id,
        channel = ?job.channel,
        recipient = %job.recipient,
        "Dispatching notification"
    );
    Ok(())
}
