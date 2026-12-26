use crypto_vault::custody_chain::{verify_custody_chain, CustodyHandoffBlock};

#[test]
fn test_custody_chain_verifies_complete_handoff_sequence() {
    let genesis_prev = "0".repeat(64);
    let b0 = CustodyHandoffBlock::seal_new(
        0,
        "ATELIER-FW26-880",
        "did:atelier:paris-cambon",
        "PAR-ATELIER-01",
        1798000000,
        genesis_prev,
    );
    let b1 = CustodyHandoffBlock::seal_new(
        1,
        "ATELIER-FW26-880",
        "did:courier:ferrari-armored",
        "CDG-VAULT-TRANSIT",
        1798003600,
        b0.block_hash.clone(),
    );
    let b2 = CustodyHandoffBlock::seal_new(
        2,
        "ATELIER-FW26-880",
        "did:salon:tokyo-ginza",
        "TYO-SALON-VIP",
        1798040000,
        b1.block_hash.clone(),
    );

    assert!(verify_custody_chain(&[b0, b1, b2]));
}

#[test]
fn test_custody_chain_detects_tampering_and_backdated_timestamps() {
    let genesis_prev = "0".repeat(64);
    let b0 = CustodyHandoffBlock::seal_new(
        0,
        "ATELIER-FW26-880",
        "did:atelier:paris-cambon",
        "PAR-ATELIER-01",
        1798000000,
        genesis_prev,
    );
    let mut b1 = CustodyHandoffBlock::seal_new(
        1,
        "ATELIER-FW26-880",
        "did:courier:ferrari-armored",
        "CDG-VAULT-TRANSIT",
        1798003600,
        b0.block_hash.clone(),
    );

    // Tamper with custodian DID without resealing
    b1.custodian_did = "did:unknown:hijacker".to_string();
    assert!(!verify_custody_chain(&[b0.clone(), b1]));

    // Backdated timestamp must fail even if properly sealed
    let backdated = CustodyHandoffBlock::seal_new(
        1,
        "ATELIER-FW26-880",
        "did:courier:ferrari-armored",
        "CDG-VAULT-TRANSIT",
        1797999000,
        b0.block_hash.clone(),
    );
    assert!(!verify_custody_chain(&[b0, backdated]));
    assert!(!verify_custody_chain(&[]));
}
