package com.clothyyy.concierge

import org.junit.jupiter.api.Assertions.*
import org.junit.jupiter.api.Test

class MeasurementDeltaValidatorTest {

    private val validator = MeasurementDeltaValidator()

    @Test
    fun `classifies minor tailoring within 2_5cm delta`() {
        val base = GarmentMeasurementsCm(44.0, 96.0, 78.0, 62.0, 108.0)
        val client = GarmentMeasurementsCm(44.3, 97.5, 79.8, 62.2, 108.0)

        val result = validator.assessFitDelta(base, client)

        assertEquals(TailoringSeverity.MINOR_TAILORING, result.severity)
        assertEquals(1.8, result.maxDeltaCm)
        assertEquals(listOf("chest", "waist"), result.flaggedZones)
        assertEquals(4, result.estimatedAtelierHours)
    }

    @Test
    fun `requires couture rebuild when structural delta exceeds 5_5cm`() {
        val base = GarmentMeasurementsCm(44.0, 96.0, 78.0, 62.0, 108.0)
        val client = GarmentMeasurementsCm(50.5, 104.0, 82.0, 62.0, 108.0)

        val result = validator.assessFitDelta(base, client)

        assertEquals(TailoringSeverity.COUTURE_REBUILD, result.severity)
        assertEquals(8.0, result.maxDeltaCm)
        assertEquals(32, result.estimatedAtelierHours)
    }
}
