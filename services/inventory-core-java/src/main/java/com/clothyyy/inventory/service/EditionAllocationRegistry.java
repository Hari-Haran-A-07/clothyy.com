package com.clothyyy.inventory.service;

import java.util.Map;
import java.util.Optional;
import java.util.concurrent.ConcurrentHashMap;

/**
 * Manages numbered couture edition allocations (e.g., 1/20..20/20) with conflict protection
 * so VIP patrons can reserve specific archival edition numbers.
 */
public class EditionAllocationRegistry {

    public record EditionSeries(String sku, int totalEditionSize, Map<Integer, String> reservedOwners) {
        public int availableCount() {
            return totalEditionSize - reservedOwners.size();
        }
    }

    public record AllocationResult(boolean allocated, String editionLabel, String reason) {}

    private final Map<String, EditionSeries> registry = new ConcurrentHashMap<>();

    public void registerSeries(String sku, int totalEditionSize) {
        if (totalEditionSize <= 0) {
            throw new IllegalArgumentException("Edition size must be positive.");
        }
        registry.putIfAbsent(sku, new EditionSeries(sku, totalEditionSize, new ConcurrentHashMap<>()));
    }

    public AllocationResult reserveEditionNumber(String sku, int editionNumber, String patronId) {
        EditionSeries series = registry.get(sku);
        if (series == null) {
            return new AllocationResult(false, "", "SERIES_NOT_REGISTERED");
        }
        if (editionNumber < 1 || editionNumber > series.totalEditionSize()) {
            return new AllocationResult(false, "", "EDITION_NUMBER_OUT_OF_RANGE");
        }

        String existingOwner = series.reservedOwners().putIfAbsent(editionNumber, patronId);
        String label = String.format("%s #%d/%d", sku, editionNumber, series.totalEditionSize());

        if (existingOwner != null) {
            return new AllocationResult(false, label, "EDITION_NUMBER_ALREADY_ALLOCATED");
        }
        return new AllocationResult(true, label, "ALLOCATED");
    }

    public Optional<String> getEditionOwner(String sku, int editionNumber) {
        EditionSeries series = registry.get(sku);
        if (series == null) {
            return Optional.empty();
        }
        return Optional.ofNullable(series.reservedOwners().get(editionNumber));
    }

    public int getRemainingCount(String sku) {
        EditionSeries series = registry.get(sku);
        return series == null ? 0 : series.availableCount();
    }
}
