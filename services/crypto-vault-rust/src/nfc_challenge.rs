use sha2::{Digest, Sha256};

/// Represents a cryptographic challenge-response payload from an embedded luxury garment NFC seal
#[derive(Debug, Clone, PartialEq, Eq)]
pub struct NfcTapChallenge {
    pub tag_uid: String,
    pub garment_serial: String,
    pub tap_counter: u32,
    pub reader_nonce: String,
}

/// Result of verifying an NFC tag cryptographic tap response
#[derive(Debug, Clone, PartialEq, Eq)]
pub enum NfcVerificationStatus {
    Verified { next_expected_counter: u32 },
    ReplayDetected { last_counter: u32, received_counter: u32 },
    InvalidSignature,
    MalformedTagUid,
}

impl NfcTapChallenge {
    pub fn new(
        tag_uid: impl Into<String>,
        garment_serial: impl Into<String>,
        tap_counter: u32,
        reader_nonce: impl Into<String>,
    ) -> Self {
        Self {
            tag_uid: tag_uid.into(),
            garment_serial: garment_serial.into(),
            tap_counter,
            reader_nonce: reader_nonce.into(),
        }
    }

    /// Computes expected keyed SHA-256 tag response digest for a given tap counter and nonce
    pub fn compute_expected_mac(&self, tag_master_key: &str) -> String {
        let mut hasher = Sha256::new();
        hasher.update(b"NFC_TAG_V2:");
        hasher.update(self.tag_uid.as_bytes());
        hasher.update(b"|");
        hasher.update(self.garment_serial.as_bytes());
        hasher.update(b"|");
        hasher.update(self.tap_counter.to_be_bytes());
        hasher.update(b"|");
        hasher.update(self.reader_nonce.as_bytes());
        hasher.update(tag_master_key.as_bytes());
        hex::encode(hasher.finalize())
    }

    /// Validates tag UID format, anti-replay counter progression, and cryptographic MAC response
    pub fn verify_response(
        &self,
        presented_mac: &str,
        tag_master_key: &str,
        last_recorded_counter: u32,
    ) -> NfcVerificationStatus {
        let normalized_uid = self.tag_uid.trim();
        if normalized_uid.len() < 8 || !normalized_uid.chars().all(|c| c.is_ascii_hexdigit() || c == ':') {
            return NfcVerificationStatus::MalformedTagUid;
        }

        if self.tap_counter <= last_recorded_counter {
            return NfcVerificationStatus::ReplayDetected {
                last_counter: last_recorded_counter,
                received_counter: self.tap_counter,
            };
        }

        let expected = self.compute_expected_mac(tag_master_key);
        if expected.eq_ignore_ascii_case(presented_mac) {
            NfcVerificationStatus::Verified {
                next_expected_counter: self.tap_counter.saturating_add(1),
            }
        } else {
            NfcVerificationStatus::InvalidSignature
        }
    }
}
