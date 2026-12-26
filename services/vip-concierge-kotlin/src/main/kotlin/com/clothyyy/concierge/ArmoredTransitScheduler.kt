package com.clothyyy.concierge

import java.time.Instant

enum class CourierSecurityTier {
    WHITE_GLOVE_PRIVATE,
    ARMORED_ESCORT_VAULT
}

data class GarmentTransitRequest(
    val shipmentId: String,
    val originCountry: String,
    val destinationCountry: String,
    val declaredValueEur: Double,
    val dispatchAt: Instant,
    val baseFlightHours: Long
)

data class TransitSchedulePlan(
    val shipmentId: String,
    val securityTier: CourierSecurityTier,
    val customsClearanceHours: Long,
    val estimatedArrival: Instant,
    val requiresCarnetBond: Boolean
)

class ArmoredTransitScheduler(
    private val armoredValueThresholdEur: Double = 30_000.0
) {
    fun scheduleTransit(request: GarmentTransitRequest): TransitSchedulePlan {
        require(request.declaredValueEur > 0.0) { "Declared value must be positive." }

        val isCrossBorder = !request.originCountry.equals(request.destinationCountry, ignoreCase = true)
        val tier = if (request.declaredValueEur >= armoredValueThresholdEur) {
            CourierSecurityTier.ARMORED_ESCORT_VAULT
        } else {
            CourierSecurityTier.WHITE_GLOVE_PRIVATE
        }

        val customsHours = if (isCrossBorder) 6L else 0L
        val totalSeconds = (request.baseFlightHours + customsHours) * 3600L

        return TransitSchedulePlan(
            shipmentId = request.shipmentId,
            securityTier = tier,
            customsClearanceHours = customsHours,
            estimatedArrival = request.dispatchAt.plusSeconds(totalSeconds),
            requiresCarnetBond = isCrossBorder && request.declaredValueEur >= 10_000.0
        )
    }
}
