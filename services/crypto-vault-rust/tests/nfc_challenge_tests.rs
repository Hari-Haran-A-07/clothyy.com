use crypto_vault::nfc_challenge::{NfcTapChallenge, NfcVerificationStatus};

#[test]
fn test_nfc_challenge_verifies_valid_monotonic_tap() {
    let challenge = NfcTapChallenge::new(
        "04:A3:9B:12:4C:88:1F",
        "ATELIER-FW26-019",
        15,
        "nonce-7731-paris",
    );

    let secret = "ATELIER_NFC_ROOT_KEY_2026";
    let mac = challenge.compute_expected_mac(secret);

    let status = challenge.verify_response(&mac, secret, 14);
    assert_eq!(
        status,
        NfcVerificationStatus::Verified {
            next_expected_counter: 16
        }
    );
}

#[test]
fn test_nfc_challenge_blocks_replay_and_invalid_signature() {
    let challenge = NfcTapChallenge::new(
        "04A39B124C881F",
        "ATELIER-FW26-019",
        10,
        "nonce-replay",
    );

    let secret = "ATELIER_NFC_ROOT_KEY_2026";
    let mac = challenge.compute_expected_mac(secret);

    // Same or lower counter than last recorded must trigger ReplayDetected
    let replay_status = challenge.verify_response(&mac, secret, 10);
    assert_eq!(
        replay_status,
        NfcVerificationStatus::ReplayDetected {
            last_counter: 10,
            received_counter: 10
        }
    );

    // Corrupted MAC with valid higher counter must trigger InvalidSignature
    let invalid_status = challenge.verify_response("deadbeef", secret, 9);
    assert_eq!(invalid_status, NfcVerificationStatus::InvalidSignature);
}

#[test]
fn test_nfc_challenge_rejects_malformed_uid() {
    let challenge = NfcTapChallenge::new("BAD!", "ATELIER-FW26-019", 2, "nonce-1");
    let status = challenge.verify_response("abcd", "key", 1);
    assert_eq!(status, NfcVerificationStatus::MalformedTagUid);
}
