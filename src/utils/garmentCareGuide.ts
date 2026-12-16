/**
 * Luxury Garment Care & Archival Storage Directive Engine.
 * Maps haute couture materials to climate thresholds, steaming safety, and specialist preservation rules.
 */
export type CoutureTextile =
  | 'mulberry_silk'
  | 'vicuna_wool'
  | 'lambskin_leather'
  | 'metallic_brocade'
  | 'cashmere';

export interface GarmentCareProfile {
  textile: CoutureTextile;
  idealTempCelsius: [number, number];
  idealHumidityPercent: [number, number];
  allowDirectSteam: boolean;
  storageContainer: string;
  cleaningMethod: string;
  maintenanceIntervalDays: number;
}

const CARE_PROFILES: Record<CoutureTextile, GarmentCareProfile> = {
  mulberry_silk: {
    textile: 'mulberry_silk',
    idealTempCelsius: [16, 20],
    idealHumidityPercent: [45, 55],
    allowDirectSteam: false,
    storageContainer: 'Acid-free archival tissue & breathable unbleached muslin bag',
    cleaningMethod: 'Specialist hydrocarbon gentle couture clean only',
    maintenanceIntervalDays: 180,
  },
  vicuna_wool: {
    textile: 'vicuna_wool',
    idealTempCelsius: [14, 18],
    idealHumidityPercent: [40, 50],
    allowDirectSteam: true,
    storageContainer: 'Cedar-lined breathable wool garment cover',
    cleaningMethod: 'Soft horsehair brushing and seasonal cold-vault airing',
    maintenanceIntervalDays: 120,
  },
  lambskin_leather: {
    textile: 'lambskin_leather',
    idealTempCelsius: [15, 20],
    idealHumidityPercent: [45, 55],
    allowDirectSteam: false,
    storageContainer: 'Padded wide-shoulder hanger in ventilated cotton cover',
    cleaningMethod: 'Master leather artisan conditioning; zero water immersion',
    maintenanceIntervalDays: 90,
  },
  metallic_brocade: {
    textile: 'metallic_brocade',
    idealTempCelsius: [16, 19],
    idealHumidityPercent: [35, 45],
    allowDirectSteam: false,
    storageContainer: 'Flat archival museum box with anti-tarnish interleaving',
    cleaningMethod: 'Dry micro-suction and atelier hand-spot treatment',
    maintenanceIntervalDays: 365,
  },
  cashmere: {
    textile: 'cashmere',
    idealTempCelsius: [14, 19],
    idealHumidityPercent: [40, 50],
    allowDirectSteam: true,
    storageContainer: 'Folded flat with acid-free tissue inside cedar drawer',
    cleaningMethod: 'Cold botanical cashmere bath or specialist green solvent',
    maintenanceIntervalDays: 90,
  },
};

export function getCareProfile(textile: CoutureTextile): GarmentCareProfile {
  return CARE_PROFILES[textile];
}

export function evaluateStorageSafety(
  textile: CoutureTextile,
  ambientTempC: number,
  ambientHumidityPct: number
): { compliant: boolean; warnings: string[] } {
  const profile = CARE_PROFILES[textile];
  const warnings: string[] = [];

  if (ambientTempC < profile.idealTempCelsius[0] || ambientTempC > profile.idealTempCelsius[1]) {
    warnings.push(
      `Temperature ${ambientTempC}C outside recommended ${profile.idealTempCelsius[0]}-${profile.idealTempCelsius[1]}C range`
    );
  }

  if (
    ambientHumidityPct < profile.idealHumidityPercent[0] ||
    ambientHumidityPct > profile.idealHumidityPercent[1]
  ) {
    warnings.push(
      `Humidity ${ambientHumidityPct}% outside recommended ${profile.idealHumidityPercent[0]}-${profile.idealHumidityPercent[1]}% range`
    );
  }

  return {
    compliant: warnings.length === 0,
    warnings,
  };
}
