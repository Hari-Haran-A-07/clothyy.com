package com.clothyyy.concierge

import org.junit.jupiter.api.Assertions.*
import org.junit.jupiter.api.Test
import java.time.Instant

class ArmoredTransitSchedulerTest {

    private val scheduler = ArmoredTransitScheduler()

    @Test
    fun `assigns armored escort and customs bond for high-value international shipment`() {
        val dispatch = Instant.parse("2026-12-27T08:00:00Z")
        val plan = scheduler.scheduleTransit(
            GarmentTransitRequest(
                shipmentId = "TRN-901",
                originCountry = "FR",
                destinationCountry = "JP",
                declaredValueEur = 65_000.0,
                dispatchAt = dispatch,
                baseFlightHours = 12L
            )
        )

        assertEquals(CourierSecurityTier.ARMORED_ESCORT_VAULT, plan.securityTier)
        assertEquals(6L, plan.customsClearanceHours)
        assertTrue(plan.requiresCarnetBond)
        assertEquals(dispatch.plusSeconds(18L * 3600L), plan.estimatedArrival)
    }

    @Test
    fun `assigns domestic white glove courier without customs delay below threshold`() {
        val dispatch = Instant.parse("2026-12-27T10:00:00Z")
        val plan = scheduler.scheduleTransit(
            GarmentTransitRequest(
                shipmentId = "TRN-902",
                originCountry = "FR",
                destinationCountry = "FR",
                declaredValueEur = 12_500.0,
                dispatchAt = dispatch,
                baseFlightHours = 3L
            )
        )

        assertEquals(CourierSecurityTier.WHITE_GLOVE_PRIVATE, plan.securityTier)
        assertEquals(0L, plan.customsClearanceHours)
        assertFalse(plan.requiresCarnetBond)
        assertEquals(dispatch.plusSeconds(3L * 3600L), plan.estimatedArrival)
    }
}
