use crypto_vault::ownership_transfer::OwnershipTransferChallenge;

#[test]
fn test_valid_ownership_transfer_verification() {
    let challenge = OwnershipTransferChallenge::new(
        "COUT-SN-2026-441",
        "did:patron:paris-001",
        "did:patron:tokyo-088",
        1797400000,
        3600,
        "nonce-9981-af",
    );

    let key = "ATELIER_MASTER_KEY_V2";
    let token = challenge.compute_transfer_token(key);

    assert_eq!(token.len(), 64);
    assert!(challenge.verify_transfer_token(&token, key, 1797401800));
}

#[test]
fn test_rejects_expired_or_tampered_transfer_token() {
    let challenge = OwnershipTransferChallenge::new(
        "COUT-SN-2026-441",
        "did:patron:paris-001",
        "did:patron:tokyo-088",
        1797400000,
        900,
        "nonce-9981-af",
    );

    let key = "ATELIER_MASTER_KEY_V2";
    let token = challenge.compute_transfer_token(key);

    // Past expires_epoch (1797400900)
    assert!(!challenge.verify_transfer_token(&token, key, 1797401000));
    // Wrong atelier key
    assert!(!challenge.verify_transfer_token(&token, "WRONG_KEY", 1797400100));
}

#[test]
fn test_rejects_self_transfer() {
    let self_challenge = OwnershipTransferChallenge::new(
        "COUT-SN-2026-441",
        "did:patron:paris-001",
        "did:patron:paris-001",
        1797400000,
        3600,
        "nonce-self",
    );

    let key = "ATELIER_MASTER_KEY_V2";
    let token = self_challenge.compute_transfer_token(key);
    assert!(!self_challenge.verify_transfer_token(&token, key, 1797400100));
}
