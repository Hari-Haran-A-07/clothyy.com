/**
 * Runway Camera Feed Router for Live Couture Broadcasts.
 * Controls VIP tier access across multi-angle video streams (Front Row, Backstage, Atelier Closeup).
 */
const CAMERA_FEED_POLICY = {
  MAIN_RUNWAY: { minTierRank: 0, maxBitrateKbps: 6000 },
  FRONT_ROW: { minTierRank: 2, maxBitrateKbps: 12000 },
  BACKSTAGE: { minTierRank: 3, maxBitrateKbps: 12000 },
  ATELIER_CLOSEUP: { minTierRank: 1, maxBitrateKbps: 8000 },
};

const TIER_RANK = {
  PUBLIC: 0,
  MEMBER: 1,
  PLATINUM: 2,
  ATELIER_ELITE: 3,
};

class CameraFeedRouter {
  constructor() {
    this.subscriptions = new Map(); // socketId -> { angle, clientId, tier }
  }

  subscribe(socketId, clientId, tier, requestedAngle) {
    const policy = CAMERA_FEED_POLICY[requestedAngle];
    if (!policy) {
      return { granted: false, reason: 'UNKNOWN_CAMERA_ANGLE' };
    }

    const clientRank = TIER_RANK[tier] ?? 0;
    if (clientRank < policy.minTierRank) {
      return {
        granted: false,
        reason: 'INSUFFICIENT_VIP_TIER',
        requiredTierRank: policy.minTierRank,
      };
    }

    this.subscriptions.set(socketId, {
      angle: requestedAngle,
      clientId,
      tier,
      maxBitrateKbps: policy.maxBitrateKbps,
    });

    return {
      granted: true,
      angle: requestedAngle,
      maxBitrateKbps: policy.maxBitrateKbps,
    };
  }

  unsubscribe(socketId) {
    return this.subscriptions.delete(socketId);
  }

  getAudienceBreakdown() {
    const counts = {
      MAIN_RUNWAY: 0,
      FRONT_ROW: 0,
      BACKSTAGE: 0,
      ATELIER_CLOSEUP: 0,
    };

    for (const sub of this.subscriptions.values()) {
      counts[sub.angle] = (counts[sub.angle] || 0) + 1;
    }

    return counts;
  }
}

module.exports = { CameraFeedRouter, CAMERA_FEED_POLICY, TIER_RANK };
