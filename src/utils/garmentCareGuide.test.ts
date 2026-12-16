import { describe, it, expect } from 'vitest';
import { getCareProfile, evaluateStorageSafety } from './garmentCareGuide';

describe('garmentCareGuide', () => {
  it('returns archival preservation instructions for delicate brocade', () => {
    const profile = getCareProfile('metallic_brocade');
    expect(profile.allowDirectSteam).toBe(false);
    expect(profile.idealHumidityPercent).toEqual([35, 45]);
    expect(profile.storageContainer).toContain('anti-tarnish');
  });

  it('validates compliant vault storage environment', () => {
    const check = evaluateStorageSafety('mulberry_silk', 18, 50);
    expect(check.compliant).toBe(true);
    expect(check.warnings).toHaveLength(0);
  });

  it('flags humidity and temperature excursions with descriptive alerts', () => {
    const check = evaluateStorageSafety('lambskin_leather', 28, 72);
    expect(check.compliant).toBe(false);
    expect(check.warnings).toHaveLength(2);
    expect(check.warnings[0]).toContain('Temperature 28C');
    expect(check.warnings[1]).toContain('Humidity 72%');
  });
});
