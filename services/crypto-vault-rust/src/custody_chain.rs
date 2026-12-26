use sha2::{Digest, Sha256};

/// Represents an immutable custody handoff record along a luxury garment's provenance chain
#[derive(Debug, Clone, PartialEq, Eq)]
pub struct CustodyHandoffBlock {
    pub sequence: u64,
    pub garment_serial: String,
    pub custodian_did: String,
    pub facility_code: String,
    pub timestamp_epoch: u64,
    pub previous_hash: String,
    pub block_hash: String,
}

impl CustodyHandoffBlock {
    pub fn compute_hash(
        sequence: u64,
        garment_serial: &str,
        custodian_did: &str,
        facility_code: &str,
        timestamp_epoch: u64,
        previous_hash: &str,
    ) -> String {
        let mut hasher = Sha256::new();
        hasher.update(b"CUSTODY_V1:");
        hasher.update(sequence.to_le_bytes());
        hasher.update(b"|");
        hasher.update(garment_serial.as_bytes());
        hasher.update(b"|");
        hasher.update(custodian_did.as_bytes());
        hasher.update(b"|");
        hasher.update(facility_code.as_bytes());
        hasher.update(b"|");
        hasher.update(timestamp_epoch.to_le_bytes());
        hasher.update(b"|");
        hasher.update(previous_hash.as_bytes());
        hex::encode(hasher.finalize())
    }

    pub fn seal_new(
        sequence: u64,
        garment_serial: impl Into<String>,
        custodian_did: impl Into<String>,
        facility_code: impl Into<String>,
        timestamp_epoch: u64,
        previous_hash: impl Into<String>,
    ) -> Self {
        let serial_str = garment_serial.into();
        let custodian_str = custodian_did.into();
        let facility_str = facility_code.into();
        let prev_str = previous_hash.into();
        let block_hash = Self::compute_hash(
            sequence,
            &serial_str,
            &custodian_str,
            &facility_str,
            timestamp_epoch,
            &prev_str,
        );

        Self {
            sequence,
            garment_serial: serial_str,
            custodian_did: custodian_str,
            facility_code: facility_str,
            timestamp_epoch,
            previous_hash: prev_str,
            block_hash,
        }
    }
}

/// Validates continuity, serial consistency, monotonic timestamps, and SHA-256 link hashes
pub fn verify_custody_chain(blocks: &[CustodyHandoffBlock]) -> bool {
    if blocks.is_empty() {
        return false;
    }

    let expected_serial = &blocks[0].garment_serial;
    let genesis_prev = "0".repeat(64);

    for (idx, block) in blocks.iter().enumerate() {
        if &block.garment_serial != expected_serial {
            return false;
        }
        if block.sequence != idx as u64 {
            return false;
        }
        let expected_prev = if idx == 0 {
            &genesis_prev
        } else {
            if block.timestamp_epoch < blocks[idx - 1].timestamp_epoch {
                return false;
            }
            &blocks[idx - 1].block_hash
        };

        if !block.previous_hash.eq_ignore_ascii_case(expected_prev) {
            return false;
        }

        let recomputed = CustodyHandoffBlock::compute_hash(
            block.sequence,
            &block.garment_serial,
            &block.custodian_did,
            &block.facility_code,
            block.timestamp_epoch,
            &block.previous_hash,
        );
        if !block.block_hash.eq_ignore_ascii_case(&recomputed) {
            return false;
        }
    }

    true
}
