package com.clothyyy.inventory.service;

import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.*;

class EditionAllocationRegistryTest {

    @Test
    void shouldAllocatePreferredEditionNumberAndPreventDuplicates() {
        var registry = new EditionAllocationRegistry();
        registry.registerSeries("COUT-COAT-FW26", 15);

        var firstAttempt = registry.reserveEditionNumber("COUT-COAT-FW26", 7, "VIP-PARIS-01");
        assertTrue(firstAttempt.allocated());
        assertEquals("COUT-COAT-FW26 #7/15", firstAttempt.editionLabel());
        assertEquals(14, registry.getRemainingCount("COUT-COAT-FW26"));

        var duplicateAttempt = registry.reserveEditionNumber("COUT-COAT-FW26", 7, "VIP-TOKYO-04");
        assertFalse(duplicateAttempt.allocated());
        assertEquals("EDITION_NUMBER_ALREADY_ALLOCATED", duplicateAttempt.reason());
        assertEquals("VIP-PARIS-01", registry.getEditionOwner("COUT-COAT-FW26", 7).orElse(null));
    }

    @Test
    void shouldRejectOutOfRangeOrUnregisteredEditionRequests() {
        var registry = new EditionAllocationRegistry();
        registry.registerSeries("COUT-GOWN-SS27", 10);

        var outOfRange = registry.reserveEditionNumber("COUT-GOWN-SS27", 11, "VIP-MILAN-02");
        assertFalse(outOfRange.allocated());
        assertEquals("EDITION_NUMBER_OUT_OF_RANGE", outOfRange.reason());

        var unknownSku = registry.reserveEditionNumber("UNKNOWN-SKU", 1, "VIP-MILAN-02");
        assertFalse(unknownSku.allocated());
        assertEquals("SERIES_NOT_REGISTERED", unknownSku.reason());
    }
}
