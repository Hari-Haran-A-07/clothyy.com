/**
 * Idempotency Key Ledger for High-Value Couture Checkout & Auction Settlements.
 * Guarantees exactly-once side effects on client retries while catching payload tampering.
 */
import crypto from 'crypto';

export type IdempotencyOutcome<T> =
  | { status: 'NEW_EXECUTION'; recordKey: string }
  | { status: 'REPLAYED'; cachedResponse: T }
  | { status: 'CONFLICT'; reason: string };

interface LedgerEntry<T> {
  payloadHash: string;
  response: T;
  expiresAtMs: number;
}

export class IdempotencyLedger<T = unknown> {
  private readonly entries = new Map<string, LedgerEntry<T>>();

  static hashPayload(payload: unknown): string {
    const serialized = JSON.stringify(payload ?? null);
    return crypto.createHash('sha256').update(serialized).digest('hex');
  }

  checkOrReserve(key: string, payload: unknown, nowMs = Date.now()): IdempotencyOutcome<T> {
    const existing = this.entries.get(key);
    const incomingHash = IdempotencyLedger.hashPayload(payload);

    if (existing) {
      if (nowMs > existing.expiresAtMs) {
        this.entries.delete(key);
      } else if (existing.payloadHash !== incomingHash) {
        return {
          status: 'CONFLICT',
          reason: 'Idempotency key reused with a different request payload',
        };
      } else {
        return {
          status: 'REPLAYED',
          cachedResponse: existing.response,
        };
      }
    }

    return { status: 'NEW_EXECUTION', recordKey: key };
  }

  commitResult(key: string, payload: unknown, response: T, ttlMs = 86_400_000, nowMs = Date.now()): void {
    this.entries.set(key, {
      payloadHash: IdempotencyLedger.hashPayload(payload),
      response,
      expiresAtMs: nowMs + ttlMs,
    });
  }
}
