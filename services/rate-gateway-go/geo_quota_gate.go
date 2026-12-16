package main

import (
	"sync"
	"time"
)

// RegionalDropRule governs regional release windows and unit reservation caps
type RegionalDropRule struct {
	RegionCode  string
	EmbargoEnds time.Time
	MaxQuota    int
	Claimed     int
}

// GeoQuotaGate enforces regional embargo times and drop allocations per edge POP
type GeoQuotaGate struct {
	mu      sync.Mutex
	regions map[string]*RegionalDropRule
}

func NewGeoQuotaGate() *GeoQuotaGate {
	return &GeoQuotaGate{
		regions: make(map[string]*RegionalDropRule),
	}
}

func (g *GeoQuotaGate) ConfigureRegion(regionCode string, embargoEnds time.Time, maxQuota int) {
	g.mu.Lock()
	defer g.mu.Unlock()

	g.regions[regionCode] = &RegionalDropRule{
		RegionCode:  regionCode,
		EmbargoEnds: embargoEnds,
		MaxQuota:    maxQuota,
		Claimed:     0,
	}
}

func (g *GeoQuotaGate) TryClaimSlot(regionCode string, now time.Time) (bool, string) {
	g.mu.Lock()
	defer g.mu.Unlock()

	rule, exists := g.regions[regionCode]
	if !exists {
		return false, "REGION_UNCONFIGURED"
	}

	if now.Before(rule.EmbargoEnds) {
		return false, "EMBARGO_ACTIVE"
	}

	if rule.Claimed >= rule.MaxQuota {
		return false, "QUOTA_EXHAUSTED"
	}

	rule.Claimed++
	return true, "ALLOWED"
}

func (g *GeoQuotaGate) RemainingQuota(regionCode string) int {
	g.mu.Lock()
	defer g.mu.Unlock()

	rule, exists := g.regions[regionCode]
	if !exists {
		return 0
	}
	remaining := rule.MaxQuota - rule.Claimed
	if remaining < 0 {
		return 0
	}
	return remaining
}
