import { describe, it, expect } from 'vitest';
import { DownstreamHealthAggregator, type DownstreamProbe } from './healthAggregator';

describe('DownstreamHealthAggregator', () => {
  const aggregator = new DownstreamHealthAggregator(15_000);

  it('reports READY when all critical and advisory probes are healthy and fresh', () => {
    const now = 100_000;
    const probes: DownstreamProbe[] = [
      { serviceName: 'crypto-vault-rust', critical: true, healthy: true, latencyMs: 12, checkedAtMs: 95_000 },
      { serviceName: 'inventory-core-java', critical: true, healthy: true, latencyMs: 28, checkedAtMs: 98_000 },
      { serviceName: 'ai-engine-python', critical: false, healthy: true, latencyMs: 42, checkedAtMs: 99_000 },
    ];

    const report = aggregator.evaluate(probes, now);
    expect(report.overallStatus).toBe('READY');
    expect(report.criticalFailures).toEqual([]);
    expect(report.degradedServices).toEqual([]);
    expect(report.maxLatencyMs).toBe(42);
  });

  it('reports DEGRADED for non-critical failures and UNAVAILABLE for stale/failed critical services', () => {
    const now = 100_000;
    const degraded = aggregator.evaluate(
      [
        { serviceName: 'crypto-vault-rust', critical: true, healthy: true, latencyMs: 10, checkedAtMs: 99_000 },
        { serviceName: 'ai-engine-python', critical: false, healthy: false, latencyMs: 900, checkedAtMs: 99_000 },
      ],
      now
    );
    expect(degraded.overallStatus).toBe('DEGRADED');
    expect(degraded.degradedServices).toEqual(['ai-engine-python']);

    const unavailable = aggregator.evaluate(
      [
        { serviceName: 'crypto-vault-rust', critical: true, healthy: true, latencyMs: 15, checkedAtMs: 70_000 },
      ],
      now
    );
    expect(unavailable.overallStatus).toBe('UNAVAILABLE');
    expect(unavailable.staleServices).toEqual(['crypto-vault-rust']);
    expect(unavailable.criticalFailures).toEqual(['crypto-vault-rust']);
  });
});
