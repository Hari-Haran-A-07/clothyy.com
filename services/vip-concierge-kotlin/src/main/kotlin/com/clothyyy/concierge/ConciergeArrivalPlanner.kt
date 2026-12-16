package com.clothyyy.concierge

import java.time.Instant

data class VipArrivalManifest(
    val clientId: String,
    val preferredLanguage: String,
    val airportCode: String,
    val touchdownTime: Instant,
    val transferMinutes: Long
)

data class ChauffeurProfile(
    val chauffeurId: String,
    val spokenLanguages: Set<String>,
    val assignedAirport: String,
    val availableFrom: Instant
)

data class ArrivalDispatchPlan(
    val clientId: String,
    val chauffeurId: String,
    val pickupWindowStart: Instant,
    val salonArrivalEstimate: Instant,
    val securityEscortRequired: Boolean
)

class ConciergeArrivalPlanner(
    private val customsLeadMinutes: Long = 20L
) {
    fun planArrivalDispatch(
        manifest: VipArrivalManifest,
        chauffeurs: List<ChauffeurProfile>,
        isArchivePieceTransport: Boolean
    ): ArrivalDispatchPlan? {
        val pickupTime = manifest.touchdownTime.plusSeconds(customsLeadMinutes * 60)

        val eligibleChauffeur = chauffeurs
            .filter { it.assignedAirport == manifest.airportCode }
            .filter { !it.availableFrom.isAfter(pickupTime) }
            .sortedByDescending { it.spokenLanguages.contains(manifest.preferredLanguage) }
            .firstOrNull() ?: return null

        val salonEta = pickupTime.plusSeconds(manifest.transferMinutes * 60)

        return ArrivalDispatchPlan(
            clientId = manifest.clientId,
            chauffeurId = eligibleChauffeur.chauffeurId,
            pickupWindowStart = pickupTime,
            salonArrivalEstimate = salonEta,
            securityEscortRequired = isArchivePieceTransport
        )
    }
}
