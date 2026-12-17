const { describe, it } = require('node:test');
const assert = require('node:assert');
const { CameraFeedRouter } = require('./camera-feed-router');

describe('CameraFeedRouter', () => {
  it('permits ATELIER_ELITE access to BACKSTAGE and tracks audience breakdown', () => {
    const router = new CameraFeedRouter();

    const sub1 = router.subscribe('sock-1', 'vip-01', 'ATELIER_ELITE', 'BACKSTAGE');
    const sub2 = router.subscribe('sock-2', 'pub-09', 'PUBLIC', 'MAIN_RUNWAY');

    assert.strictEqual(sub1.granted, true);
    assert.strictEqual(sub1.maxBitrateKbps, 12000);
    assert.strictEqual(sub2.granted, true);

    const breakdown = router.getAudienceBreakdown();
    assert.strictEqual(breakdown.BACKSTAGE, 1);
    assert.strictEqual(breakdown.MAIN_RUNWAY, 1);

    router.unsubscribe('sock-1');
    assert.strictEqual(router.getAudienceBreakdown().BACKSTAGE, 0);
  });

  it('denies PUBLIC tier access to FRONT_ROW and BACKSTAGE feeds', () => {
    const router = new CameraFeedRouter();

    const deniedFront = router.subscribe('sock-3', 'pub-10', 'PUBLIC', 'FRONT_ROW');
    assert.strictEqual(deniedFront.granted, false);
    assert.strictEqual(deniedFront.reason, 'INSUFFICIENT_VIP_TIER');

    const unknownAngle = router.subscribe('sock-4', 'vip-01', 'ATELIER_ELITE', 'DRONE_CAM');
    assert.strictEqual(unknownAngle.granted, false);
    assert.strictEqual(unknownAngle.reason, 'UNKNOWN_CAMERA_ANGLE');
  });
});
