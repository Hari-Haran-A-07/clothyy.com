/**
 * Bounded Priority Backpressure Queue for Live Auction WebSockets.
 * Preserves high-priority bid and hammer events while shedding low-priority telemetry under load.
 */
const PRIORITY_RANK = {
  CRITICAL: 3, // Hammer fall, bid acceptance
  NORMAL: 2,   // Outbid notices, timer sync
  LOW: 1,      // Ambient watcher count ticks
};

class BackpressurePriorityQueue {
  constructor(maxCapacity = 100) {
    if (maxCapacity <= 0) {
      throw new Error('maxCapacity must be positive');
    }
    this.maxCapacity = maxCapacity;
    this.queue = [];
    this.droppedCount = 0;
  }

  enqueue(frame, priority = 'NORMAL') {
    const rank = PRIORITY_RANK[priority] || PRIORITY_RANK.NORMAL;
    const entry = { frame, priority, rank, enqueuedAt: Date.now() };

    if (this.queue.length >= this.maxCapacity) {
      const lowestIdx = this._findLowestPriorityIndex();
      if (lowestIdx === -1 || this.queue[lowestIdx].rank >= rank) {
        this.droppedCount += 1;
        return { accepted: false, droppedFrame: entry.frame };
      }
      const [evicted] = this.queue.splice(lowestIdx, 1);
      this.droppedCount += 1;
      this.queue.push(entry);
      return { accepted: true, evictedFrame: evicted.frame };
    }

    this.queue.push(entry);
    return { accepted: true, evictedFrame: null };
  }

  dequeueNext() {
    if (this.queue.length === 0) return null;

    let bestIdx = 0;
    for (let i = 1; i < this.queue.length; i++) {
      if (this.queue[i].rank > this.queue[bestIdx].rank) {
        bestIdx = i;
      }
    }
    const [selected] = this.queue.splice(bestIdx, 1);
    return selected.frame;
  }

  _findLowestPriorityIndex() {
    if (this.queue.length === 0) return -1;
    let minIdx = 0;
    for (let i = 1; i < this.queue.length; i++) {
      if (this.queue[i].rank < this.queue[minIdx].rank) {
        minIdx = i;
      }
    }
    return minIdx;
  }

  getMetrics() {
    return {
      depth: this.queue.length,
      maxCapacity: this.maxCapacity,
      droppedCount: this.droppedCount,
    };
  }
}

module.exports = { BackpressurePriorityQueue, PRIORITY_RANK };
