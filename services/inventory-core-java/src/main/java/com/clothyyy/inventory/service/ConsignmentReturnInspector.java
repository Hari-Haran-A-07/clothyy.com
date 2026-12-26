package com.clothyyy.inventory.service;

/**
 * Evaluates returned try-at-home / trunk-show garments and classifies restock vs atelier quarantine.
 */
public class ConsignmentReturnInspector {

    public enum InspectionDisposition {
        IMMEDIATE_RESTOCK,
        ATELIER_STEAM_REFRESH,
        QUARANTINE_REPAIR
    }

    public record ReturnInspectionInput(
        String garmentSerial,
        boolean securitySealIntact,
        boolean dustBagIncluded,
        int fabricWearScore, // 0 (mint) to 10 (damaged)
        boolean visibleStainOrSnag
    ) {}

    public record InspectionReport(
        String garmentSerial,
        InspectionDisposition disposition,
        boolean depositFullRefundApproved,
        String notes
    ) {}

    public InspectionReport inspectReturn(ReturnInspectionInput input) {
        if (input.visibleStainOrSnag() || input.fabricWearScore() >= 5) {
            return new InspectionReport(
                input.garmentSerial(),
                InspectionDisposition.QUARANTINE_REPAIR,
                false,
                "Visible damage or excessive wear score requires master atelier restoration"
            );
        }

        if (!input.securitySealIntact() || !input.dustBagIncluded() || input.fabricWearScore() > 0) {
            return new InspectionReport(
                input.garmentSerial(),
                InspectionDisposition.ATELIER_STEAM_REFRESH,
                input.securitySealIntact(),
                "Requires ozone steam refresh and packaging replacement prior to salon relisting"
            );
        }

        return new InspectionReport(
            input.garmentSerial(),
            InspectionDisposition.IMMEDIATE_RESTOCK,
            true,
            "Pristine condition with intact security seal"
        );
    }
}
