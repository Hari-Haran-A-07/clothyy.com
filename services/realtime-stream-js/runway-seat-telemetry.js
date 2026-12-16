/**
 * Live Runway Seat Telemetry & Front-Row VIP Occupancy Tracker.
 * Tracks reserved salon seats, confirmed guest check-ins, and live seat occupancy across couture shows.
 */
class RunwaySeatTelemetry {
  constructor(showCode, totalSeats, frontRowQuota) {
    if (totalSeats <= 0) {
      throw new Error('totalSeats must be strictly positive');
    }
    this.showCode = showCode;
    this.totalSeats = totalSeats;
    this.frontRowQuota = Math.min(frontRowQuota, totalSeats);
    this.holds = new Map();
    this.checkedIn = new Map();
  }

  holdSeat(seatNumber, vipId, isFrontRow = false) {
    if (this.checkedIn.has(seatNumber) || this.holds.has(seatNumber)) {
      return { granted: false, reason: 'SEAT_UNAVAILABLE' };
    }
    if (this.holds.size + this.checkedIn.size >= this.totalSeats) {
      return { granted: false, reason: 'VENUE_AT_CAPACITY' };
    }
    if (isFrontRow && this.getFrontRowAssignedCount() >= this.frontRowQuota) {
      return { granted: false, reason: 'FRONT_ROW_QUOTA_EXHAUSTED' };
    }

    const record = { seatNumber, vipId, isFrontRow, heldAt: Date.now() };
    this.holds.set(seatNumber, record);
    return { granted: true, record };
  }

  checkInGuest(seatNumber, vipId) {
    const existingHold = this.holds.get(seatNumber);
    if (existingHold && existingHold.vipId !== vipId) {
      return { checkedIn: false, reason: 'HOLD_MISMATCH' };
    }

    const isFrontRow = existingHold ? existingHold.isFrontRow : false;
    this.holds.delete(seatNumber);
    this.checkedIn.set(seatNumber, { seatNumber, vipId, isFrontRow, checkedInAt: Date.now() });

    return { checkedIn: true, occupancyRate: this.getOccupancyRate() };
  }

  getFrontRowAssignedCount() {
    let count = 0;
    for (const item of this.holds.values()) {
      if (item.isFrontRow) count += 1;
    }
    for (const item of this.checkedIn.values()) {
      if (item.isFrontRow) count += 1;
    }
    return count;
  }

  getOccupancyRate() {
    return Number(((this.checkedIn.size / this.totalSeats) * 100).toFixed(2));
  }

  getTelemetrySnapshot() {
    return {
      showCode: this.showCode,
      totalSeats: this.totalSeats,
      activeHolds: this.holds.size,
      checkedInGuests: this.checkedIn.size,
      frontRowRemaining: Math.max(0, this.frontRowQuota - this.getFrontRowAssignedCount()),
      occupancyPercent: this.getOccupancyRate(),
    };
  }
}

module.exports = { RunwaySeatTelemetry };
