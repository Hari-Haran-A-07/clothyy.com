package main

import (
	"sync"
	"time"
)

// LeakyBucketShaper smooths bursty webhook traffic using a deterministic constant leak rate.
type LeakyBucketShaper struct {
	mu           sync.Mutex
	capacity     float64
	waterLevel   float64
	leakRatePerS float64
	lastLeakAt   time.Time
}

func NewLeakyBucketShaper(capacity int, leakRatePerSecond float64, startAt time.Time) *LeakyBucketShaper {
	if capacity < 1 {
		capacity = 1
	}
	if leakRatePerSecond <= 0 {
		leakRatePerSecond = 1.0
	}
	return &LeakyBucketShaper{
		capacity:     float64(capacity),
		waterLevel:   0,
		leakRatePerS: leakRatePerSecond,
		lastLeakAt:   startAt,
	}
}

func (b *LeakyBucketShaper) AdmitAt(now time.Time) (bool, float64) {
	b.mu.Lock()
	defer b.mu.Unlock()

	if now.After(b.lastLeakAt) {
		elapsed := now.Sub(b.lastLeakAt).Seconds()
		b.waterLevel -= elapsed * b.leakRatePerS
		if b.waterLevel < 0 {
			b.waterLevel = 0
		}
		b.lastLeakAt = now
	}

	if b.waterLevel+1.0 > b.capacity {
		return false, b.waterLevel
	}

	b.waterLevel += 1.0
	return true, b.waterLevel
}
