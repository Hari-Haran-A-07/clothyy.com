-- Migration 009: Numbered Couture Edition Allocations & NFC Seal Tap Verification Logs
-- Tracks exclusive edition numbers per SKU and monotonic anti-replay hardware NFC tag tap events

CREATE TABLE IF NOT EXISTS couture_edition_allocations (
    allocation_id VARCHAR(64) PRIMARY KEY,
    garment_sku VARCHAR(64) NOT NULL,
    edition_number INT NOT NULL,
    total_edition_size INT NOT NULL,
    patron_id VARCHAR(64) NOT NULL,
    allocated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT uq_edition_sku_number UNIQUE (garment_sku, edition_number),
    CONSTRAINT chk_edition_bounds CHECK (edition_number >= 1 AND edition_number <= total_edition_size)
);

CREATE INDEX IF NOT EXISTS idx_edition_allocations_patron ON couture_edition_allocations(patron_id);

CREATE TABLE IF NOT EXISTS nfc_seal_tap_events (
    event_id BIGSERIAL PRIMARY KEY,
    tag_uid VARCHAR(64) NOT NULL,
    garment_serial VARCHAR(64) NOT NULL,
    tap_counter BIGINT NOT NULL,
    reader_nonce VARCHAR(128) NOT NULL,
    verification_status VARCHAR(32) NOT NULL, -- VERIFIED, REPLAY_DETECTED, INVALID_SIGNATURE
    verifier_node VARCHAR(64) NOT NULL,
    recorded_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_nfc_taps_tag_counter ON nfc_seal_tap_events(tag_uid, tap_counter DESC);
CREATE INDEX IF NOT EXISTS idx_nfc_taps_serial ON nfc_seal_tap_events(garment_serial);
