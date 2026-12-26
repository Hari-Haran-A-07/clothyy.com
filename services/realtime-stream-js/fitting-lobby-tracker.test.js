const { describe, it } = require('node:test');
const assert = require('node:assert');
const { FittingLobbyTracker } = require('./fitting-lobby-tracker');

describe('FittingLobbyTracker', () => {
  it('transitions room from WAITING to IN_SESSION when patron and tailor join', () => {
    const tracker = new FittingLobbyTracker(3);

    const patronJoin = tracker.joinRoom('FIT-PARIS-09', 'vip-001', 'VIP_PATRON', 30);
    assert.strictEqual(patronJoin.joined, true);
    assert.strictEqual(patronJoin.roomStatus, 'WAITING');
    assert.strictEqual(patronJoin.streamProfile, '4K_HDR_DRAPE');

    const tailorJoin = tracker.joinRoom('FIT-PARIS-09', 'tailor-marc', 'MASTER_TAILOR', 8);
    assert.strictEqual(tailorJoin.joined, true);
    assert.strictEqual(tailorJoin.roomStatus, 'IN_SESSION');
    assert.strictEqual(tailorJoin.streamProfile, 'HD_STANDARD');
  });

  it('enforces room capacity caps and marks room CONCLUDED when empty', () => {
    const tracker = new FittingLobbyTracker(2);
    tracker.joinRoom('FIT-MILAN-02', 'p1', 'VIP_PATRON', 10);
    tracker.joinRoom('FIT-MILAN-02', 't1', 'MASTER_TAILOR', 10);

    const rejected = tracker.joinRoom('FIT-MILAN-02', 'stylist-1', 'STYLIST', 10);
    assert.strictEqual(rejected.joined, false);
    assert.strictEqual(rejected.reason, 'ROOM_AT_CAPACITY');

    tracker.leaveRoom('FIT-MILAN-02', 'p1');
    tracker.leaveRoom('FIT-MILAN-02', 't1');
    assert.strictEqual(tracker.getRoomState('FIT-MILAN-02').status, 'CONCLUDED');
  });
});
