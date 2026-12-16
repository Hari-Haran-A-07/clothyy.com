const { describe, it } = require('node:test');
const assert = require('node:assert');
const { BackpressurePriorityQueue } = require('./backpressure-queue');

describe('BackpressurePriorityQueue', () => {
  it('dispatches CRITICAL events ahead of NORMAL and LOW events', () => {
    const pq = new BackpressurePriorityQueue(10);
    pq.enqueue({ type: 'WATCHER_PING' }, 'LOW');
    pq.enqueue({ type: 'TIMER_TICK' }, 'NORMAL');
    pq.enqueue({ type: 'HAMMER_FALL', lotId: 'LOT-09' }, 'CRITICAL');

    assert.strictEqual(pq.dequeueNext().type, 'HAMMER_FALL');
    assert.strictEqual(pq.dequeueNext().type, 'TIMER_TICK');
    assert.strictEqual(pq.dequeueNext().type, 'WATCHER_PING');
  });

  it('evicts lowest priority frame when queue reaches capacity', () => {
    const pq = new BackpressurePriorityQueue(2);
    pq.enqueue({ id: 1, type: 'AMBIENT_PULSE' }, 'LOW');
    pq.enqueue({ id: 2, type: 'OUTBID_ALERT' }, 'NORMAL');

    const res = pq.enqueue({ id: 3, type: 'WINNING_BID' }, 'CRITICAL');
    assert.strictEqual(res.accepted, true);
    assert.strictEqual(res.evictedFrame.id, 1);
    assert.strictEqual(pq.getMetrics().droppedCount, 1);
  });
});
