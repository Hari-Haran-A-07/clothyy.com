package main

import (
	"testing"
)

func TestAdaptiveConcurrencyLimiter_EnforcesCapAndAdapts(t *testing.T) {
	limiter := NewAdaptiveConcurrencyLimiter(2, 1, 8)

	if !limiter.Acquire() || !limiter.Acquire() {
		t.Fatal("expected initial 2 acquisitions to succeed")
	}

	if limiter.Acquire() {
		t.Fatal("expected 3rd acquisition to be rejected at capacity 2")
	}

	// Healthy release increases capacity up to maxLimit
	limiter.Release(true)
	capAfterHealthy, inFlight, rejected := limiter.Snapshot()
	if capAfterHealthy != 3 || inFlight != 1 || rejected != 1 {
		t.Fatalf("unexpected snapshot after healthy release: cap=%d inFlight=%d rejected=%d", capAfterHealthy, inFlight, rejected)
	}

	// Unhealthy release halves capacity down toward minLimit
	limiter.Release(false)
	capAfterError, inFlightAfterError, _ := limiter.Snapshot()
	if capAfterError != 1 || inFlightAfterError != 0 {
		t.Fatalf("unexpected snapshot after unhealthy release: cap=%d inFlight=%d", capAfterError, inFlightAfterError)
	}
}
