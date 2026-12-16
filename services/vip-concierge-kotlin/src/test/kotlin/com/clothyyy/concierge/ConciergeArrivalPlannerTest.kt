package com.clothyyy.concierge

import org.junit.jupiter.api.Assertions.*
import org.junit.jupiter.api.Test
import java.time.Instant

class ConciergeArrivalPlannerTest {

    private val planner = ConciergeArrivalPlanner(customsLeadMinutes = 20L)

    @Test
    fun `matches multilingual chauffeur at destination airport`() {
        val touchdown = Instant.parse("2026-12-22T09:00:00Z")
        val manifest = VipArrivalManifest(
            clientId = "VIP-KYOTO-09",
            preferredLanguage = "Japanese",
            airportCode = "LBG",
            touchdownTime = touchdown,
            transferMinutes = 35L
        )

        val chauffeurs = listOf(
            ChauffeurProfile("CHF-EN", setOf("English", "French"), "LBG", touchdown),
            ChauffeurProfile("CHF-JP", setOf("Japanese", "French"), "LBG", touchdown.plusSeconds(600))
        )

        val plan = planner.planArrivalDispatch(manifest, chauffeurs, isArchivePieceTransport = true)

        assertNotNull(plan)
        assertEquals("CHF-JP", plan?.chauffeurId)
        assertEquals(touchdown.plusSeconds(55 * 60), plan?.salonArrivalEstimate)
        assertTrue(plan?.securityEscortRequired == true)
    }

    @Test
    fun `returns null when no chauffeur is available before pickup`() {
        val touchdown = Instant.parse("2026-12-22T09:00:00Z")
        val manifest = VipArrivalManifest("VIP-NYC-11", "English", "CDG", touchdown, 45L)

        val lateChauffeurs = listOf(
            ChauffeurProfile("CHF-LATE", setOf("English"), "CDG", touchdown.plusSeconds(3600))
        )

        assertNull(planner.planArrivalDispatch(manifest, lateChauffeurs, false))
    }
}
