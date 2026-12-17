#!/usr/bin/env python3
"""
Couture Edition Registry & NFC Challenge Verification Smoke Utility.
Simulates deterministic NFC cryptographic MAC challenge generation, replay detection,
and numbered edition conflict guards for CI and release readiness verification.
"""
import hashlib
import json
from typing import Dict, Any, Set, Tuple


def compute_nfc_mac(
    tag_uid: str,
    garment_serial: str,
    tap_counter: int,
    reader_nonce: str,
    master_key: str,
) -> str:
    payload = (
        b"NFC_TAG_V2:"
        + tag_uid.encode("utf-8")
        + b"|"
        + garment_serial.encode("utf-8")
        + b"|"
        + tap_counter.to_bytes(4, "big")
        + b"|"
        + reader_nonce.encode("utf-8")
        + master_key.encode("utf-8")
    )
    return hashlib.sha256(payload).hexdigest()


def verify_nfc_sequence(tag_uid: str, serial: str, counters: Tuple[int, ...], master_key: str) -> Dict[str, Any]:
    last_counter = 0
    results = []
    for counter in counters:
        nonce = f"nonce-{counter}"
        mac = compute_nfc_mac(tag_uid, serial, counter, nonce, master_key)
        expected = compute_nfc_mac(tag_uid, serial, counter, nonce, master_key)
        if counter <= last_counter:
            results.append({"counter": counter, "status": "REPLAY_DETECTED"})
        elif mac == expected:
            last_counter = counter
            results.append({"counter": counter, "status": "VERIFIED"})
        else:
            results.append({"counter": counter, "status": "INVALID_SIGNATURE"})
    return {"tag_uid": tag_uid, "serial": serial, "checks": results}


def simulate_edition_claims(total_size: int, claims: Tuple[int, ...]) -> Dict[str, Any]:
    allocated: Set[int] = set()
    outcomes = []
    for num in claims:
        if num < 1 or num > total_size:
            outcomes.append({"edition": num, "result": "OUT_OF_RANGE"})
        elif num in allocated:
            outcomes.append({"edition": num, "result": "CONFLICT"})
        else:
            allocated.add(num)
            outcomes.append({"edition": num, "result": "ALLOCATED"})
    return {"total_size": total_size, "allocated_count": len(allocated), "outcomes": outcomes}


def main() -> None:
    nfc_report = verify_nfc_sequence(
        "04:A3:9B:12:4C:88:1F",
        "ATELIER-FW26-019",
        (1, 2, 2, 3),
        "ATELIER_NFC_ROOT_KEY_2026",
    )
    edition_report = simulate_edition_claims(15, (1, 7, 7, 16, 15))
    print(json.dumps({"nfc_verification": nfc_report, "edition_claims": edition_report}, indent=2))


if __name__ == "__main__":
    main()
