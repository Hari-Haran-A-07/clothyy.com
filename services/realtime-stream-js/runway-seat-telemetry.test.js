const { describe, it } = require('node:test');
const assert = require('node:assert');
const { RunwaySeatTelemetry } = require('./runway-seat-telemetry');

describe('RunwaySeatTelemetry', () => {
  it('allocates front-row holds up to quota and tracks check-ins', () => {
    const tracker = new RunwaySeatTelemetry('PARIS-COUTURE-FW26', 100, 2);

    const hold1 = tracker.holdSeat('A1', 'VIP-ANNA', true);
    const hold2 = tracker.holdSeat('A2', 'VIP-KARL', true);
    const hold3 = tracker.holdSeat('A3', 'VIP-LUCA', true);

    assert.strictEqual(hold1.granted, true);
    assert.strictEqual(hold2.granted, true);
    assert.strictEqual(hold3.granted, false);
    assert.strictEqual(hold3.reason, 'FRONT_ROW_QUOTA_EXHAUSTED');

    const checkIn = tracker.checkInGuest('A1', 'VIP-ANNA');
    assert.strictEqual(checkIn.checkedIn, true);
    assert.strictEqual(checkIn.occupancyRate, 1);
  });

  it('prevents checking in a seat held by a different VIP patron', () => {
    const tracker = new RunwaySeatTelemetry('MILAN-SPRING', 50, 10);
    tracker.holdSeat('B4', 'VIP-001', false);

    const mismatch = tracker.checkInGuest('B4', 'VIP-999');
    assert.strictEqual(mismatch.checkedIn, false);
    assert.strictEqual(mismatch.reason, 'HOLD_MISMATCH');
  });
});
