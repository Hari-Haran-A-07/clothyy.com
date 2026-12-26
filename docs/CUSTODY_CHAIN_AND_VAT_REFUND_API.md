# Custody Chain Provenance & Export VAT Refund API (OpenAPI 3.1)

Documents the API contracts served across `crypto-vault-rust`, `financial-ledger-csharp`, `vip-concierge-kotlin`, and `bff-gateway-ts`.

## Base URL
`https://api.clothyy.com/v1/compliance`

## Authentication
- `Authorization: Bearer <jwt>`
- Required Scopes: `custody:verify` or `finance:vat-refund`

---

## Endpoints

### 1. `POST /custody/verify-chain`
Validates a garment's complete SHA-256 chain-of-custody handoff ledger from atelier origin to salon delivery.

#### Request Body
```json
{
  "garmentSerial": "ATELIER-FW26-880",
  "blocks": [
    {
      "sequence": 0,
      "custodianDid": "did:atelier:paris-cambon",
      "facilityCode": "PAR-ATELIER-01",
      "timestampEpoch": 1798000000,
      "previousHash": "0000000000000000000000000000000000000000000000000000000000000000",
      "blockHash": "9e4a1c..."
    }
  ]
}
```

#### Response (`200 OK`)
```json
{
  "garmentSerial": "ATELIER-FW26-880",
  "chainValid": true,
  "handoffCount": 1
}
```

---

### 2. `POST /vat-refund/estimate`
Computes visitor export tax-free VAT refund eligibility and net payout after operator handling fees.

#### Request Body
```json
{
  "purchaseCountryCode": "FR",
  "buyerResidenceCountryCode": "US",
  "grossInvoiceAmount": 12000.00,
  "customsExportStamped": true
}
```

#### Response (`200 OK`)
```json
{
  "eligible": true,
  "reason": "ELIGIBLE",
  "grossInvoiceAmount": 12000.00,
  "standardVatAmount": 2000.00,
  "processingFee": 240.00,
  "netRefundAmount": 1760.00
}
```
