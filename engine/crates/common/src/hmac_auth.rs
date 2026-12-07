use chrono::Utc;
use hmac::{Hmac, Mac};
use sha2::Sha256;

type HmacSha256 = Hmac<Sha256>;

const MAX_CLOCK_SKEW_SECS: i64 = 300; // ±5 minutes

/// Computes HMAC-SHA256 hex signature over "{timestamp}.{nonce}.{body}".
pub fn sign_payload(secret: &str, timestamp: i64, nonce: &str, body: &[u8]) -> String {
    let mut mac = HmacSha256::new_from_slice(secret.as_bytes())
        .expect("HMAC can take key of any size");
    mac.update(timestamp.to_string().as_bytes());
    mac.update(b".");
    mac.update(nonce.as_bytes());
    mac.update(b".");
    mac.update(body);
    hex::encode(mac.finalize().into_bytes())
}

/// Verifies HMAC-SHA256 signature and timestamp window (±5 min).
pub fn verify_signature(
    secret: &str,
    timestamp: i64,
    nonce: &str,
    body: &[u8],
    provided_sig_hex: &str,
) -> Result<(), &'static str> {
    let now = Utc::now().timestamp();
    if (now - timestamp).abs() > MAX_CLOCK_SKEW_SECS {
        return Err("Timestamp outside allowed ±5 minute window");
    }

    let provided_bytes = hex::decode(provided_sig_hex).map_err(|_| "Invalid signature hex")?;
    let mut mac = HmacSha256::new_from_slice(secret.as_bytes())
        .map_err(|_| "Invalid HMAC key")?;
    mac.update(timestamp.to_string().as_bytes());
    mac.update(b".");
    mac.update(nonce.as_bytes());
    mac.update(b".");
    mac.update(body);

    mac.verify_slice(&provided_bytes)
        .map_err(|_| "Signature mismatch")
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn valid_signature_passes() {
        let now = Utc::now().timestamp();
        let sig = sign_payload("super-secret", now, "nonce-123", b"{\"hello\":\"world\"}");
        assert!(verify_signature("super-secret", now, "nonce-123", b"{\"hello\":\"world\"}", &sig).is_ok());
    }

    #[test]
    fn expired_timestamp_fails() {
        let old = Utc::now().timestamp() - 600;
        let sig = sign_payload("super-secret", old, "nonce-123", b"payload");
        assert!(verify_signature("super-secret", old, "nonce-123", b"payload", &sig).is_err());
    }
}
