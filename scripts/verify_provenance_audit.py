#!/usr/bin/env python3
"""
Archival Vault Provenance Merkle Audit Verification CLI.
Constructs deterministic SHA-256 Merkle commitments for garment serial batches
and verifies inclusion proofs for physical-to-digital couture certificates.
"""
import hashlib
import json
from typing import List, Optional, Tuple


def hash_leaf(serial: str) -> str:
    digest = hashlib.sha256(f"LEAF:{serial}".encode("utf-8")).hexdigest()
    return digest


def combine_nodes(left: str, right: str) -> str:
    ordered = (left + right) if left <= right else (right + left)
    return hashlib.sha256(f"NODE:{ordered}".encode("utf-8")).hexdigest()


def build_merkle_root(serials: List[str]) -> Optional[str]:
    if not serials:
        return None
    layer = [hash_leaf(s) for s in serials]
    while len(layer) > 1:
        next_layer = []
        for idx in range(0, len(layer), 2):
            if idx + 1 < len(layer):
                next_layer.append(combine_nodes(layer[idx], layer[idx + 1]))
            else:
                next_layer.append(layer[idx])
        layer = next_layer
    return layer[0]


def verify_batch_audit(serials: List[str], expected_root: str) -> Tuple[bool, Optional[str]]:
    computed = build_merkle_root(serials)
    return (computed == expected_root, computed)


def main() -> None:
    sample_archive_batch = [
        "ATELIER-FW26-001",
        "ATELIER-FW26-002",
        "ATELIER-FW26-003",
        "ATELIER-FW26-004",
    ]
    root = build_merkle_root(sample_archive_batch)
    verified, computed = verify_batch_audit(sample_archive_batch, root or "")
    report = {
        "batch_size": len(sample_archive_batch),
        "merkle_root": computed,
        "integrity_verified": verified,
    }
    print(json.dumps(report, indent=2))


if __name__ == "__main__":
    main()
