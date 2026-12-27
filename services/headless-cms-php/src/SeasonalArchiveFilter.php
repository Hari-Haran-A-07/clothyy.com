<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Filters couture archive entries by fashion capital, decade, silhouette, and loan availability.
 */
class SeasonalArchiveFilter
{
    /**
     * @param array<int, array<string, mixed>> $archives
     * @param array<string, mixed> $criteria
     * @return array<int, array<string, mixed>>
     */
    public function filter(array $archives, array $criteria): array
    {
        return array_values(array_filter(
            $archives,
            static function (array $item) use ($criteria): bool {
                if (isset($criteria['capital']) && strcasecmp((string) ($item['capital'] ?? ''), (string) $criteria['capital']) !== 0) {
                    return false;
                }
                if (isset($criteria['decade']) && (int) ($item['decade'] ?? 0) !== (int) $criteria['decade']) {
                    return false;
                }
                if (isset($criteria['silhouette']) && strcasecmp((string) ($item['silhouette'] ?? ''), (string) $criteria['silhouette']) !== 0) {
                    return false;
                }
                if (isset($criteria['loan_available']) && (bool) ($item['loan_available'] ?? false) !== (bool) $criteria['loan_available']) {
                    return false;
                }
                return true;
            }
        ));
    }
}
