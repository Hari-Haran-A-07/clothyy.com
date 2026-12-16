package main

import (
	"testing"
	"time"
)

func TestGeoQuotaGate_EmbargoEnforcement(t *testing.T) {
	gate := NewGeoQuotaGate()
	dropTime := time.Date(2026, 12, 25, 10, 0, 0, 0, time.UTC)
	gate.ConfigureRegion("EU-PARIS", dropTime, 2)

	allowed, reason := gate.TryClaimSlot("EU-PARIS", dropTime.Add(-time.Minute))
	if allowed || reason != "EMBARGO_ACTIVE" {
		t.Fatalf("expected EMBARGO_ACTIVE before drop time, got allowed=%v reason=%s", allowed, reason)
	}
}

func TestGeoQuotaGate_QuotaLimitAndRemaining(t *testing.T) {
	gate := NewGeoQuotaGate()
	dropTime := time.Date(2026, 12, 25, 10, 0, 0, 0, time.UTC)
	gate.ConfigureRegion("JP-TOKYO", dropTime, 2)

	for i := 0; i < 2; i++ {
		allowed, reason := gate.TryClaimSlot("JP-TOKYO", dropTime.Add(time.Second))
		if !allowed || reason != "ALLOWED" {
			t.Fatalf("expected claim %d to succeed, got reason=%s", i+1, reason)
		}
	}

	if rem := gate.RemainingQuota("JP-TOKYO"); rem != 0 {
		t.Fatalf("expected 0 remaining quota, got %d", rem)
	}

	allowed, reason := gate.TryClaimSlot("JP-TOKYO", dropTime.Add(time.Second*2))
	if allowed || reason != "QUOTA_EXHAUSTED" {
		t.Fatalf("expected QUOTA_EXHAUSTED on 3rd claim, got allowed=%v reason=%s", allowed, reason)
	}
}
