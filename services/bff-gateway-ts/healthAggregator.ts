/**
 * Downstream Microservice Health Probe Aggregator for BFF Readiness Checks.
 * Distinguishes critical checkout/vault dependencies from degradable advisory services.
 */
export type ServiceReadiness = 'READY' | 'DEGRADED' | 'UNAVAILABLE';

export interface DownstreamProbe {
  serviceName: string;
  critical: boolean;
  healthy: boolean;
  latencyMs: number;
  checkedAtMs: number;
}

export interface AggregatedHealthReport {
  overallStatus: ServiceReadiness;
  criticalFailures: string[];
  degradedServices: string[];
  staleServices: string[];
  maxLatencyMs: number;
}

export class DownstreamHealthAggregator {
  private readonly probeMaxAgeMs: number;

  constructor(probeMaxAgeMs = 30_000) {
    this.probeMaxAgeMs = probeMaxAgeMs;
  }

  evaluate(probes: DownstreamProbe[], nowMs = Date.now()): AggregatedHealthReport {
    const criticalFailures: string[] = [];
    const degradedServices: string[] = [];
    const staleServices: string[] = [];
    let maxLatencyMs = 0;

    for (const probe of probes) {
      if (probe.latencyMs > maxLatencyMs) {
        maxLatencyMs = probe.latencyMs;
      }

      const isStale = nowMs - probe.checkedAtMs > this.probeMaxAgeMs;
      if (isStale) {
        staleServices.push(probe.serviceName);
      }

      if (!probe.healthy || isStale) {
        if (probe.critical) {
          criticalFailures.push(probe.serviceName);
        } else {
          degradedServices.push(probe.serviceName);
        }
      }
    }

    let overallStatus: ServiceReadiness = 'READY';
    if (criticalFailures.length > 0) {
      overallStatus = 'UNAVAILABLE';
    } else if (degradedServices.length > 0) {
      overallStatus = 'DEGRADED';
    }

    return {
      overallStatus,
      criticalFailures,
      degradedServices,
      staleServices,
      maxLatencyMs,
    };
  }
}
