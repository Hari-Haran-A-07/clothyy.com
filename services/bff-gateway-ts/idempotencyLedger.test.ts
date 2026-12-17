import { describe, it, expect } from 'vitest';
import { IdempotencyLedger } from './idempotencyLedger';

describe('IdempotencyLedger', () => {
  it('replays cached checkout settlement for identical retries within TTL', () => {
    const ledger = new IdempotencyLedger<{ orderId: string; status: string }>();
    const payload = { sku: 'COUT-SILK-01', amountEur: 14500 };

    const initial = ledger.checkOrReserve('idem-key-100', payload, 1_000);
    expect(initial.status).toBe('NEW_EXECUTION');

    ledger.commitResult('idem-key-100', payload, { orderId: 'ORD-900', status: 'PAID' }, 60_000, 1_000);

    const replay = ledger.checkOrReserve('idem-key-100', payload, 5_000);
    expect(replay).toEqual({
      status: 'REPLAYED',
      cachedResponse: { orderId: 'ORD-900', status: 'PAID' },
    });
  });

  it('detects payload conflicts and expires entries past TTL', () => {
    const ledger = new IdempotencyLedger<{ ok: boolean }>();
    const originalPayload = { sku: 'COUT-01', amountEur: 9000 };

    ledger.commitResult('idem-key-200', originalPayload, { ok: true }, 1_000, 10_000);

    const conflict = ledger.checkOrReserve('idem-key-200', { sku: 'COUT-01', amountEur: 9999 }, 10_500);
    expect(conflict.status).toBe('CONFLICT');

    const expired = ledger.checkOrReserve('idem-key-200', originalPayload, 12_000);
    expect(expired.status).toBe('NEW_EXECUTION');
  });
});
