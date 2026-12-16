-- Migration 007: Archival Vault Climate Telemetry and Heritage Restoration Repair Ledgers
-- Tracks environmental monitoring readings and VIP atelier garment restoration claims

CREATE TABLE IF NOT EXISTS vault_climate_readings (
    reading_id BIGSERIAL PRIMARY KEY,
    vault_zone_id VARCHAR(64) NOT NULL,
    material_class VARCHAR(64) NOT NULL,
    temperature_celsius NUMERIC(5, 2) NOT NULL,
    relative_humidity_pct NUMERIC(5, 2) NOT NULL,
    compliance_status VARCHAR(24) NOT NULL DEFAULT 'NOMINAL',
    recorded_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_vault_climate_zone_time ON vault_climate_readings(vault_zone_id, recorded_at DESC);
CREATE INDEX IF NOT EXISTS idx_vault_climate_status ON vault_climate_readings(compliance_status);

CREATE TABLE IF NOT EXISTS heritage_repair_ledgers (
    repair_id VARCHAR(64) PRIMARY KEY,
    garment_serial VARCHAR(64) NOT NULL,
    client_id VARCHAR(64) NOT NULL,
    tier_at_claim VARCHAR(32) NOT NULL,
    restoration_scope TEXT NOT NULL,
    estimated_cost_eur NUMERIC(10, 2) NOT NULL,
    covered_by_credit_eur NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
    complimentary_courier BOOLEAN NOT NULL DEFAULT false,
    status VARCHAR(32) NOT NULL DEFAULT 'REQUESTED',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    completed_at TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS idx_heritage_repair_client ON heritage_repair_ledgers(client_id);
CREATE INDEX IF NOT EXISTS idx_heritage_repair_garment ON heritage_repair_ledgers(garment_serial);
