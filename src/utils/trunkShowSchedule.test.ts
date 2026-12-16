import { describe, it, expect } from 'vitest';
import {
  resolveTrunkShowPhase,
  formatCountdownLabel,
  formatSalonLocalTime,
} from './trunkShowSchedule';

describe('trunkShowSchedule', () => {
  const base = Date.UTC(2026, 11, 20, 10, 0, 0);
  const hour = 3600 * 1000;

  it('determines accurate RSVP phase across trunk show timeline', () => {
    const vipStart = base;
    const publicOpen = base + 24 * hour;
    const eventStart = base + 48 * hour;
    const eventEnd = base + 52 * hour;

    expect(resolveTrunkShowPhase(base - hour, vipStart, publicOpen, eventStart, eventEnd)).toBe('UPCOMING');
    expect(resolveTrunkShowPhase(base + 2 * hour, vipStart, publicOpen, eventStart, eventEnd)).toBe('VIP_EARLY_ACCESS');
    expect(resolveTrunkShowPhase(base + 26 * hour, vipStart, publicOpen, eventStart, eventEnd)).toBe('OPEN_RSVP');
    expect(resolveTrunkShowPhase(base + 49 * hour, vipStart, publicOpen, eventStart, eventEnd)).toBe('LIVE_SALON');
    expect(resolveTrunkShowPhase(base + 55 * hour, vipStart, publicOpen, eventStart, eventEnd)).toBe('CONCLUDED');
  });

  it('formats countdown string accurately', () => {
    const target = base + (2 * 24 + 5) * hour + 15 * 60000;
    expect(formatCountdownLabel(target, base)).toBe('02d 05h 15m');
    expect(formatCountdownLabel(base - 1000, base)).toBe('00d 00h 00m');
  });

  it('formats local salon time in target fashion capital timezone', () => {
    const formatted = formatSalonLocalTime(Date.UTC(2026, 11, 20, 12, 0, 0), 'TOKYO');
    expect(formatted).toContain('21:00');
  });
});
