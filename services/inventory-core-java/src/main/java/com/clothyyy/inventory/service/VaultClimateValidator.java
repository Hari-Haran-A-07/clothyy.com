package com.clothyyy.inventory.service;

import java.util.ArrayList;
import java.util.List;

/**
 * Validates temperature and relative humidity sensors inside climate-controlled couture vaults.
 */
public class VaultClimateValidator {

    public enum ArchiveMaterialClass {
        SILK_ORGANZA(16.0, 20.0, 45.0, 55.0),
        VICUNA_CASHMERE(14.0, 18.0, 40.0, 50.0),
        HERITAGE_LEATHER(15.0, 20.0, 45.0, 55.0),
        METALLIC_BROCADE(16.0, 19.0, 35.0, 45.0);

        final double minTempC;
        final double maxTempC;
        final double minHumidityPct;
        final double maxHumidityPct;

        ArchiveMaterialClass(double minTempC, double maxTempC, double minHumidityPct, double maxHumidityPct) {
            this.minTempC = minTempC;
            this.maxTempC = maxTempC;
            this.minHumidityPct = minHumidityPct;
            this.maxHumidityPct = maxHumidityPct;
        }
    }

    public record ClimateCheckResult(boolean compliant, String severity, List<String> breaches) {}

    public ClimateCheckResult evaluateSensorReading(
        ArchiveMaterialClass materialClass,
        double measuredTempC,
        double measuredHumidityPct
    ) {
        List<String> breaches = new ArrayList<>();

        if (measuredTempC < materialClass.minTempC || measuredTempC > materialClass.maxTempC) {
            breaches.add(String.format("Temperature %.1fC outside [%.1f, %.1f]",
                measuredTempC, materialClass.minTempC, materialClass.maxTempC));
        }

        if (measuredHumidityPct < materialClass.minHumidityPct || measuredHumidityPct > materialClass.maxHumidityPct) {
            breaches.add(String.format("Humidity %.1f%% outside [%.1f, %.1f]",
                measuredHumidityPct, materialClass.minHumidityPct, materialClass.maxHumidityPct));
        }

        String severity = breaches.isEmpty() ? "NOMINAL" : (breaches.size() >= 2 ? "CRITICAL" : "WARNING");
        return new ClimateCheckResult(breaches.isEmpty(), severity, List.copyOf(breaches));
    }
}
