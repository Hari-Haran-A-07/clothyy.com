package com.clothyyy.concierge

import kotlin.math.abs

enum class TailoringSeverity {
    NO_ADJUSTMENT,
    MINOR_TAILORING,
    PATTERN_RECUT,
    COUTURE_REBUILD
}

data class GarmentMeasurementsCm(
    val shoulder: Double,
    val chest: Double,
    val waist: Double,
    val sleeve: Double,
    val length: Double
)

data class AlterationAssessment(
    val maxDeltaCm: Double,
    val severity: TailoringSeverity,
    val flaggedZones: List<String>,
    val estimatedAtelierHours: Int
)

class MeasurementDeltaValidator {

    fun assessFitDelta(patternBase: GarmentMeasurementsCm, clientMeasured: GarmentMeasurementsCm): AlterationAssessment {
        val zoneDeltas = mapOf(
            "shoulder" to abs(clientMeasured.shoulder - patternBase.shoulder),
            "chest" to abs(clientMeasured.chest - patternBase.chest),
            "waist" to abs(clientMeasured.waist - patternBase.waist),
            "sleeve" to abs(clientMeasured.sleeve - patternBase.sleeve),
            "length" to abs(clientMeasured.length - patternBase.length)
        )

        val flaggedZones = zoneDeltas.filterValues { it > 0.5 }.keys.sorted()
        val maxDelta = zoneDeltas.values.maxOrNull() ?: 0.0

        val (severity, hours) = when {
            maxDelta <= 0.5 -> TailoringSeverity.NO_ADJUSTMENT to 0
            maxDelta <= 2.5 -> TailoringSeverity.MINOR_TAILORING to 4
            maxDelta <= 5.5 -> TailoringSeverity.PATTERN_RECUT to 14
            else -> TailoringSeverity.COUTURE_REBUILD to 32
        }

        return AlterationAssessment(
            maxDeltaCm = Math.round(maxDelta * 100.0) / 100.0,
            severity = severity,
            flaggedZones = flaggedZones,
            estimatedAtelierHours = hours
        )
    }
}
