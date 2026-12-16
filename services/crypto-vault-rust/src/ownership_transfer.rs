use sha2::{Digest, Sha256};

/// Represents an authorized cryptographic handoff between two VIP patrons
#[derive(Debug, Clone, PartialEq, Eq)]
pub struct OwnershipTransferChallenge {
    pub garment_serial: String,
    pub seller_did: String,
    pub buyer_did: String,
    pub issued_epoch: u64,
    pub expires_epoch: u64,
    pub nonce: String,
}

impl OwnershipTransferChallenge {
    pub fn new(
        garment_serial: impl Into<String>,
        seller_did: impl Into<String>,
        buyer_did: impl Into<String>,
        issued_epoch: u64,
        ttl_seconds: u64,
        nonce: impl Into<String>,
    ) -> Self {
        Self {
            garment_serial: garment_serial.into(),
            seller_did: seller_did.into(),
            buyer_did: buyer_did.into(),
            issued_epoch,
            expires_epoch: issued_epoch.saturating_add(ttl_seconds),
            nonce: nonce.into(),
        }
    }

    /// Derives a deterministic transfer token hash binding both DIDs, garment serial, and nonce
    pub fn compute_transfer_token(&self, atelier_countersign_key: &str) -> String {
        let mut hasher = Sha256::new();
        hasher.update(b"TRANSFER_V1:");
        hasher.update(self.garment_serial.as_bytes());
        hasher.update(b"|");
        hasher.update(self.seller_did.as_bytes());
        hasher.update(b"|");
        hasher.update(self.buyer_did.as_bytes());
        hasher.update(self.issued_epoch.to_le_bytes());
        hasher.update(self.expires_epoch.to_le_bytes());
        hasher.update(self.nonce.as_bytes());
        hasher.update(atelier_countersign_key.as_bytes());
        hex::encode(hasher.finalize())
    }

    /// Validates token authenticity, non-self-transfer constraint, and expiration window
    pub fn verify_transfer_token(
        &self,
        presented_token: &str,
        atelier_countersign_key: &str,
        current_epoch: u64,
    ) -> bool {
        if self.seller_did == self.buyer_did || current_epoch > self.expires_epoch {
            return false;
        }
        let expected = self.compute_transfer_token(atelier_countersign_key);
        expected.eq_ignore_ascii_case(presented_token)
    }
}
