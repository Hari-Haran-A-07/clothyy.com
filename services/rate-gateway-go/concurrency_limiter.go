package main

import (
	"sync"
)

// AdaptiveConcurrencyLimiter protects downstream luxury checkout and vault services
// using AIMD (Additive Increase / Multiplicative Decrease) inflight request capping.
type AdaptiveConcurrencyLimiter struct {
	mu          sync.Mutex
	minLimit    int
	maxLimit    int
	currentCap  int
	inFlight    int
	rejectedCnt int
}

func NewAdaptiveConcurrencyLimiter(initialCap, minLimit, maxLimit int) *AdaptiveConcurrencyLimiter {
	if minLimit < 1 {
		minLimit = 1
	}
	if maxLimit < minLimit {
		maxLimit = minLimit
	}
	if initialCap < minLimit {
		initialCap = minLimit
	}
	if initialCap > maxLimit {
		initialCap = maxLimit
	}

	return &AdaptiveConcurrencyLimiter{
		minLimit:   minLimit,
		maxLimit:   maxLimit,
		currentCap: initialCap,
	}
}

func (l *AdaptiveConcurrencyLimiter) Acquire() bool {
	l.mu.Lock()
	defer l.mu.Unlock()

	if l.inFlight >= l.currentCap {
		l.rejectedCnt++
		return false
	}

	l.inFlight++
	return true
}

func (l *AdaptiveConcurrencyLimiter) Release(upstreamHealthy bool) {
	l.mu.Lock()
	defer l.mu.Unlock()

	if l.inFlight > 0 {
		l.inFlight--
	}

	if upstreamHealthy {
		if l.currentCap < l.maxLimit {
			l.currentCap++
		}
	} else {
		halved := l.currentCap / 2
		if halved < l.minLimit {
			halved = l.minLimit
		}
		l.currentCap = halved
	}
}

func (l *AdaptiveConcurrencyLimiter) Snapshot() (currentCap int, inFlight int, rejected int) {
	l.mu.Lock()
	defer l.mu.Unlock()
	return l.currentCap, l.inFlight, l.rejectedCnt
}
