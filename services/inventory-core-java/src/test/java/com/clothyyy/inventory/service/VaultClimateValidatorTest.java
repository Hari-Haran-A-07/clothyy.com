package com.clothyyy.inventory.service;

import com.clothyyy.inventory.service.VaultClimateValidator.ArchiveMaterialClass;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.*;

class VaultClimateValidatorTest {

    private final VaultClimateValidator validator = new VaultClimateValidator();

    @Test
    void shouldReturnNominalWithinThresholds() {
        var result = validator.evaluateSensorReading(ArchiveMaterialClass.SILK_ORGANZA, 18.0, 50.0);

        assertTrue(result.compliant());
        assertEquals("NOMINAL", result.severity());
        assertTrue(result.breaches().isEmpty());
    }

    @Test
    void shouldReportCriticalWhenBothTemperatureAndHumidityBreach() {
        var result = validator.evaluateSensorReading(ArchiveMaterialClass.METALLIC_BROCADE, 25.5, 68.0);

        assertFalse(result.compliant());
        assertEquals("CRITICAL", result.severity());
        assertEquals(2, result.breaches().size());
    }
}
