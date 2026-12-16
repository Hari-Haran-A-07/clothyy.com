/**
 * Private Trunk Show RSVP Countdown & Fashion Capital Timezone Formatter.
 * Coordinates VIP early-access windows across Paris, Milan, New York, Tokyo, and Dubai salons.
 */
export type SalonCapital = 'PARIS' | 'MILAN' | 'NEW_YORK' | 'TOKYO' | 'DUBAI';

export type TrunkShowPhase = 'UPCOMING' | 'VIP_EARLY_ACCESS' | 'OPEN_RSVP' | 'LIVE_SALON' | 'CONCLUDED';

const CAPITAL_TIMEZONES: Record<SalonCapital, string> = {
  PARIS: 'Europe/Paris',
  MILAN: 'Europe/Rome',
  NEW_YORK: 'America/New_York',
  TOKYO: 'Asia/Tokyo',
  DUBAI: 'Asia/Dubai',
};

export function resolveTrunkShowPhase(
  nowEpochMs: number,
  vipEarlyAccessStartMs: number,
  publicOpenMs: number,
  eventStartMs: number,
  eventEndMs: number
): TrunkShowPhase {
  if (nowEpochMs >= eventEndMs) {
    return 'CONCLUDED';
  }
  if (nowEpochMs >= eventStartMs) {
    return 'LIVE_SALON';
  }
  if (nowEpochMs >= publicOpenMs) {
    return 'OPEN_RSVP';
  }
  if (nowEpochMs >= vipEarlyAccessStartMs) {
    return 'VIP_EARLY_ACCESS';
  }
  return 'UPCOMING';
}

export function formatCountdownLabel(targetEpochMs: number, nowEpochMs: number): string {
  const remainingMs = Math.max(0, targetEpochMs - nowEpochMs);
  if (remainingMs === 0) {
    return '00d 00h 00m';
  }

  const totalMinutes = Math.floor(remainingMs / 60000);
  const days = Math.floor(totalMinutes / (60 * 24));
  const hours = Math.floor((totalMinutes % (60 * 24)) / 60);
  const minutes = totalMinutes % 60;

  const pad = (n: number) => String(n).padStart(2, '0');
  return `${pad(days)}d ${pad(hours)}h ${pad(minutes)}m`;
}

export function formatSalonLocalTime(epochMs: number, capital: SalonCapital): string {
  const timeZone = CAPITAL_TIMEZONES[capital];
  return new Intl.DateTimeFormat('en-US', {
    timeZone,
    year: 'numeric',
    month: 'short',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false,
  }).format(new Date(epochMs));
}
