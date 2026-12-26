package main

import (
	"testing"
	"time"
)

func TestLeakyBucketShaper_RejectsBurstAndDrainsOverTime(t *testing.T) {
	t0 := time.Date(2026, 12, 26, 12, 0, 0, 0, time.UTC)
	shaper := NewLeakyBucketShaper(3, 1.0, t0)

	for i := 0; i < 3; i++ {
		ok, _ := shaper.AdmitAt(t0)
		if !ok {
			t.Fatalf("expected request %d within capacity 3 to be admitted", i+1)
		}
	}

	// 4th request at same instant exceeds capacity
	if ok, _ := shaper.AdmitAt(t0); ok {
		t.Fatal("expected 4th burst request at t0 to be rejected")
	}

	// After 2 seconds at leak rate 1/s, water level drops from 3 to 1
	ok, level := shaper.AdmitAt(t0.Add(2 * time.Second))
	if !ok || level != 2.0 {
		t.Fatalf("expected admission after drain with level=2.0, got ok=%v level=%.1f", ok, level)
	}
}
