# NFC Tag Challenge, Edition Registry & Auction Settlement API (OpenAPI 3.1)

This contract documents the integration surface across `crypto-vault-rust`, `inventory-core-java`, `financial-ledger-csharp`, and `bff-gateway-ts`.

## Base URL
`https://api.clothyy.com/v1/provenance`

## Authentication
- `Authorization: Bearer <jwt>`
- Idempotency Header (required for settlement mutations): `Idempotency-Key: <uuid>`

---

## Endpoints

### 1. `POST /nfc/verify-tap`
Verifies an embedded garment NFC seal tap counter and cryptographic challenge MAC to detect counterfeits or replay attacks.

#### Request Body
```json
{
  "tagUid": "04:A3:9B:12:4C:88:1F",
  "garmentSerial": "ATELIER-FW26-019",
  "tapCounter": 15,
  "readerNonce": "nonce-7731-paris",
  "presentedMac": "8c54f9e2b1d7..."
}
```

#### Response (`200 OK`)
```json
{
  "status": "VERIFIED",
  "nextExpectedCounter": 16,
  "garmentSerial": "ATELIER-FW26-019"
}
```

---

### 2. `POST /editions/{sku}/reserve`
Reserves a specific numbered couture edition (e.g., `#7/15`) for an authenticated VIP patron.

#### Request Body
```json
{
  "patronId": "VIP-PARIS-01",
  "editionNumber": 7
}
```

#### Response (`201 Created`)
```json
{
  "allocated": true,
  "editionLabel": "COUT-COAT-FW26 #7/15",
  "reason": "ALLOCATED"
}
```

---

### 3. `POST /auctions/settlement/preview`
Calculates tiered buyer's premium, archival conservation royalty, total buyer payable, and net atelier payout.

#### Request Body
```json
{
  "hammerPriceEur": 300000.00,
  "includeConservationRoyalty": true
}
```

#### Response (`200 OK`)
```json
{
  "hammerPriceEur": 300000.00,
  "buyersPremiumEur": 45000.00,
  "conservationRoyaltyEur": 7500.00,
  "totalBuyerPayableEur": 352500.00,
  "netAtelierPayoutEur": 276000.00
}
```
