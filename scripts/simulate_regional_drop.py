#!/usr/bin/env python3
"""
Synthetic Regional Couture Drop Latency & Quota Simulator.
Simulates simultaneous VIP capsule drop reservations across global fashion hubs
to validate token-bucket allocations and regional P95 response latencies.
"""
import statistics
from typing import Dict, List, Any


REGIONAL_HUBS = {
    "paris-vendome": {"quota": 450, "base_latency_ms": 14.2},
    "milan-montenapoleone": {"quota": 380, "base_latency_ms": 16.5},
    "tokyo-ginza": {"quota": 320, "base_latency_ms": 22.8},
    "nyc-madison": {"quota": 410, "base_latency_ms": 18.4},
    "dubai-difc": {"quota": 260, "base_latency_ms": 27.1},
}


def simulate_hub_drop(hub: str, demand: int) -> Dict[str, Any]:
    cfg = REGIONAL_HUBS[hub]
    accepted = min(demand, cfg["quota"])
    throttled = max(0, demand - cfg["quota"])

    latencies: List[float] = []
    for idx in range(1, max(2, accepted) + 1):
        congestion_factor = (idx / cfg["quota"]) * 18.0
        latencies.append(round(cfg["base_latency_ms"] + congestion_factor, 2))

    sorted_lat = sorted(latencies)
    p95_idx = min(len(sorted_lat) - 1, int(0.95 * len(sorted_lat)))
    return {
        "hub": hub,
        "demand": demand,
        "accepted": accepted,
        "throttled": throttled,
        "p50_ms": round(statistics.median(sorted_lat), 2),
        "p95_ms": sorted_lat[p95_idx],
    }


def main() -> None:
    demand_profile = {
        "paris-vendome": 520,
        "milan-montenapoleone": 360,
        "tokyo-ginza": 400,
        "nyc-madison": 395,
        "dubai-difc": 290,
    }
    results = [simulate_hub_drop(hub, reqs) for hub, reqs in demand_profile.items()]
    for entry in results:
        print(
            f"[{entry['hub']:21}] accepted={entry['accepted']:3d} "
            f"throttled={entry['throttled']:3d} p50={entry['p50_ms']:5.2f}ms p95={entry['p95_ms']:5.2f}ms"
        )


if __name__ == "__main__":
    main()
