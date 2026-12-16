-- Migration 008: Bespoke Installment Milestone Schedules and VIP Concierge Arrival Itineraries
-- Tracks split-payment haute couture commissions and private aviation/chauffeur salon dispatches

CREATE TABLE IF NOT EXISTS bespoke_installment_milestones (
    milestone_id VARCHAR(64) PRIMARY KEY,
    commission_id VARCHAR(64) NOT NULL,
    client_id VARCHAR(64) NOT NULL,
    phase_name VARCHAR(96) NOT NULL,
    allocation_pct NUMERIC(5, 4) NOT NULL,
    amount_eur NUMERIC(12, 2) NOT NULL,
    due_at TIMESTAMPTZ NOT NULL,
    paid_at TIMESTAMPTZ,
    status VARCHAR(32) NOT NULL DEFAULT 'SCHEDULED',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_bespoke_milestones_commission ON bespoke_installment_milestones(commission_id);
CREATE INDEX IF NOT EXISTS idx_bespoke_milestones_status_due ON bespoke_installment_milestones(status, due_at);

CREATE TABLE IF NOT EXISTS vip_arrival_itineraries (
    itinerary_id VARCHAR(64) PRIMARY KEY,
    client_id VARCHAR(64) NOT NULL,
    airport_code VARCHAR(8) NOT NULL,
    preferred_language VARCHAR(32) NOT NULL,
    assigned_chauffeur_id VARCHAR(64),
    touchdown_at TIMESTAMPTZ NOT NULL,
    salon_eta_at TIMESTAMPTZ NOT NULL,
    security_escort_required BOOLEAN NOT NULL DEFAULT false,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_vip_arrivals_client ON vip_arrival_itineraries(client_id);
CREATE INDEX IF NOT EXISTS idx_vip_arrivals_touchdown ON vip_arrival_itineraries(touchdown_at);
