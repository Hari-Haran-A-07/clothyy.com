# Vault Climate Telemetry & Archive Buyback API Specification (OpenAPI 3.1)

This contract documents internal and partner endpoints served by `inventory-core-java`, `financial-ledger-csharp`, and `bff-gateway-ts`.

## Base URL
`https://api.clothyy.com/v1/archive`

## Authentication
- `Authorization: Bearer <jwt>`
- Required Scopes: `archive:telemetry:write` or `archive:buyback:read`

---

## Endpoints

### 1. `POST /vaults/climate/evaluate`
Evaluates real-time IoT vault sensor readings against textile preservation bounds.

#### Request Body
```json
{
  "vaultZoneId": "PARIS-VAULT-B2",
  "materialClass": "METALLIC_BROCADE",
  "measuredTempC": 17.8,
  "measuredHumidityPct": 41.2
}
```

#### Response (`200 OK`)
```json
{
  "compliant": true,
  "severity": "NOMINAL",
  "breaches": []
}
```

---

### 2. `POST /buyback/valuation`
Computes an instant archival buyback appraisal incorporating edition rarity and ZKP provenance verification.

#### Request Body
```json
{
  "garmentSerial": "COUT-SN-2026-441",
  "originalPriceEur": 12000.00,
  "conditionGrade": "MuseumMint",
  "editionSize": 8,
  "hasValidZkpCertificate": true
}
```

#### Response (`200 OK`)
```json
{
  "originalPrice": 12000.00,
  "estimatedOffer": 14904.00,
  "rarityMultiplier": 1.35,
  "provenanceVerified": true
}
```
