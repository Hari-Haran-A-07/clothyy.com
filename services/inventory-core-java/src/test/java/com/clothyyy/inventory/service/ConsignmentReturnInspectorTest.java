package com.clothyyy.inventory.service;

import com.clothyyy.inventory.service.ConsignmentReturnInspector.InspectionDisposition;
import com.clothyyy.inventory.service.ConsignmentReturnInspector.ReturnInspectionInput;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.*;

class ConsignmentReturnInspectorTest {

    private final ConsignmentReturnInspector inspector = new ConsignmentReturnInspector();

    @Test
    void shouldApproveImmediateRestockWhenPristineAndSealed() {
        var report = inspector.inspectReturn(new ReturnInspectionInput(
            "COUT-SN-901", true, true, 0, false
        ));

        assertEquals(InspectionDisposition.IMMEDIATE_RESTOCK, report.disposition());
        assertTrue(report.depositFullRefundApproved());
    }

    @Test
    void shouldRouteBrokenSealOrMissingDustBagToSteamRefresh() {
        var report = inspector.inspectReturn(new ReturnInspectionInput(
            "COUT-SN-902", false, true, 1, false
        ));

        assertEquals(InspectionDisposition.ATELIER_STEAM_REFRESH, report.disposition());
        assertFalse(report.depositFullRefundApproved());
    }

    @Test
    void shouldQuarantineGarmentsWithStainsOrHighWear() {
        var report = inspector.inspectReturn(new ReturnInspectionInput(
            "COUT-SN-903", true, true, 6, true
        ));

        assertEquals(InspectionDisposition.QUARANTINE_REPAIR, report.disposition());
        assertFalse(report.depositFullRefundApproved());
    }
}
