-- Migration 010: Sealed Garment Custody Chain Handoff Ledger & Export VAT Reclaim Claims
-- Records cryptographic chain-of-custody transfers and international visitor tax-free export refunds

CREATE TABLE IF NOT EXISTS garment_custody_blocks (
    block_id BIGSERIAL PRIMARY KEY,
    garment_serial VARCHAR(64) NOT NULL,
    sequence_num BIGINT NOT NULL,
    custodian_did VARCHAR(128) NOT NULL,
    facility_code VARCHAR(64) NOT NULL,
    handoff_epoch BIGINT NOT NULL,
    previous_hash VARCHAR(64) NOT NULL,
    block_hash VARCHAR(64) NOT NULL UNIQUE,
    recorded_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT uq_custody_serial_seq UNIQUE (garment_serial, sequence_num)
);

CREATE INDEX IF NOT EXISTS idx_custody_serial_handoff ON garment_custody_blocks(garment_serial, handoff_epoch DESC);

CREATE TABLE IF NOT EXISTS vat_export_refund_claims (
    claim_id VARCHAR(64) PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL,
    purchase_country CHAR(2) NOT NULL,
    buyer_residence_country CHAR(2) NOT NULL,
    gross_invoice_eur NUMERIC(12, 2) NOT NULL,
    standard_vat_eur NUMERIC(12, 2) NOT NULL,
    operator_fee_eur NUMERIC(12, 2) NOT NULL,
    net_refund_eur NUMERIC(12, 2) NOT NULL,
    customs_stamped BOOLEAN NOT NULL DEFAULT false,
    claim_status VARCHAR(32) NOT NULL DEFAULT 'PENDING_STAMP',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_vat_claims_order ON vat_export_refund_claims(order_id);
CREATE INDEX IF NOT EXISTS idx_vat_claims_status ON vat_export_refund_claims(claim_status);
