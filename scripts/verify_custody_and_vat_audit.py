#!/usr/bin/env python3
"""
Custody Chain Integrity & Export VAT Refund Audit Simulator.
Reproduces the SHA-256 chain-of-custody sealing protocol from crypto-vault-rust
and verifies export VAT reclaim math against financial-ledger-csharp rules.
"""
import hashlib
import json
from typing import Dict, Any, List


def compute_custody_hash(
    sequence: int,
    garment_serial: str,
    custodian_did: str,
    facility_code: str,
    timestamp_epoch: int,
    previous_hash: str,
) -> str:
    payload = (
        b"CUSTODY_V1:"
        + sequence.to_bytes(8, "little")
        + b"|"
        + garment_serial.encode("utf-8")
        + b"|"
        + custodian_did.encode("utf-8")
        + b"|"
        + facility_code.encode("utf-8")
        + b"|"
        + timestamp_epoch.to_bytes(8, "little")
        + b"|"
        + previous_hash.encode("utf-8")
    )
    return hashlib.sha256(payload).hexdigest()


def verify_chain(blocks: List[Dict[str, Any]]) -> bool:
    if not blocks:
        return False
    prev_hash = "0" * 64
    prev_ts = 0
    for idx, blk in enumerate(blocks):
        if blk["sequence"] != idx or blk["previous_hash"] != prev_hash:
            return False
        if idx > 0 and blk["timestamp_epoch"] < prev_ts:
            return False
        expected = compute_custody_hash(
            blk["sequence"],
            blk["garment_serial"],
            blk["custodian_did"],
            blk["facility_code"],
            blk["timestamp_epoch"],
            blk["previous_hash"],
        )
        if blk["block_hash"] != expected:
            return False
        prev_hash = blk["block_hash"]
        prev_ts = blk["timestamp_epoch"]
    return True


def simulate_fr_vat_refund(gross_eur: float) -> Dict[str, float]:
    vat_rate = 0.20
    fee_rate = 0.12
    vat_component = round(gross_eur * vat_rate / (1.0 + vat_rate), 2)
    fee = round(vat_component * fee_rate, 2)
    return {
        "gross_invoice_eur": gross_eur,
        "vat_component_eur": vat_component,
        "operator_fee_eur": fee,
        "net_refund_eur": round(vat_component - fee, 2),
    }


def main() -> None:
    genesis = "0" * 64
    b0_hash = compute_custody_hash(0, "ATELIER-FW26-880", "did:atelier:paris", "PAR-01", 1798000000, genesis)
    b1_hash = compute_custody_hash(1, "ATELIER-FW26-880", "did:courier:vault", "CDG-02", 1798003600, b0_hash)

    chain = [
        {
            "sequence": 0,
            "garment_serial": "ATELIER-FW26-880",
            "custodian_did": "did:atelier:paris",
            "facility_code": "PAR-01",
            "timestamp_epoch": 1798000000,
            "previous_hash": genesis,
            "block_hash": b0_hash,
        },
        {
            "sequence": 1,
            "garment_serial": "ATELIER-FW26-880",
            "custodian_did": "did:courier:vault",
            "facility_code": "CDG-02",
            "timestamp_epoch": 1798003600,
            "previous_hash": b0_hash,
            "block_hash": b1_hash,
        },
    ]

    report = {
        "custody_chain_valid": verify_chain(chain),
        "fr_vat_sample": simulate_fr_vat_refund(12000.0),
    }
    print(json.dumps(report, indent=2))


if __name__ == "__main__":
    main()
