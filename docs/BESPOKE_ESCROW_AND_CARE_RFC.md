# RFC-023: Bespoke Installment Escrow & Heritage Garment Care Lifecycle

## Status
Proposed / Ready for Multi-Service Rollout

## Context
Commissioning bespoke haute couture garments spans 6 to 12 weeks across fabric sourcing, muslin toile fitting, and hand-finishing, followed by years of archival stewardship. Treating bespoke orders as single checkout charges fails to model atelier cashflow milestones or post-delivery preservation obligations.

## Architecture Overview

### 1. Three-Stage Bespoke Deposit Scheduling (`services/financial-ledger-csharp`)
`BespokeDepositScheduler` splits bespoke commissions deterministically into:
- **40% Pattern & Fabric Reservation Deposit** (due at commission start)
- **35% Muslin Toile & Second Fitting** (due at Day +21)
- **25% Final Finishing & Atelier Delivery** (due at Day +45, absorbing cent rounding drift)

Schedules are persisted in `database/008_bespoke_installments_and_arrivals.sql`.

### 2. Archival Climate Preservation (`services/inventory-core-java` & `src/utils/garmentCareGuide.ts`)
Physical storage zones enforce material-specific temperature and relative humidity envelopes (`SILK_ORGANZA`, `VICUNA_CASHMERE`, `HERITAGE_LEATHER`, `METALLIC_BROCADE`) via `VaultClimateValidator`, emitting `WARNING` or `CRITICAL` events to `vault_climate_readings`.

### 3. Heritage Restoration Credits (`services/loyalty-engine-ruby`)
`AtelierCareCredits` grants annual conservation and repair credits scaled by loyalty tier (`SILVER` through `ATELIER_ELITE`) plus an archival garment age bonus (EUR 50/year capped at EUR 500), with complimentary insured courier service for Platinum and Atelier Elite patrons.

### 4. Secondary Provenance Handoff (`services/crypto-vault-rust`)
Authorized secondary-market transfers or certified archival buybacks (`ArchiveBuybackValuator`) bind buyer and seller decentralized identifiers (DIDs) via time-bounded `OwnershipTransferChallenge` SHA-256 tokens before re-anchoring ownership.
