<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Validates editorial press accreditation tiers and runway seating zone permissions.
 */
class PressAccreditationVerifier
{
    /** @var array<string, array{seating_zone: string, backstage_access: bool, embargo_clearance: bool}> */
    private array $tierMatrix = [
        'TIER_1_PUBLICATION' => [
            'seating_zone' => 'FRONT_ROW_PRESS',
            'backstage_access' => true,
            'embargo_clearance' => true,
        ],
        'DIGITAL_EDITORIAL' => [
            'seating_zone' => 'SECOND_ROW_PRESS',
            'backstage_access' => false,
            'embargo_clearance' => true,
        ],
        'FREELANCE_PHOTOGRAPHER' => [
            'seating_zone' => 'PHOTO_RISER_PIT',
            'backstage_access' => false,
            'embargo_clearance' => false,
        ],
    ];

    /**
     * @return array{accredited: bool, seating_zone: string, backstage_access: bool, embargo_clearance: bool}
     */
    public function verifyCredentials(string $badgeCode, string $tier, bool $ndaSigned): array
    {
        $validBadge = (bool) preg_match('/^PRS-\d{4}-[A-Z]{2,4}$/', strtoupper(trim($badgeCode)));
        $policy = $this->tierMatrix[strtoupper(trim($tier))] ?? null;

        if (!$validBadge || $policy === null || !$ndaSigned) {
            return [
                'accredited' => false,
                'seating_zone' => 'DENIED',
                'backstage_access' => false,
                'embargo_clearance' => false,
            ];
        }

        return [
            'accredited' => true,
            'seating_zone' => $policy['seating_zone'],
            'backstage_access' => $policy['backstage_access'],
            'embargo_clearance' => $policy['embargo_clearance'],
        ];
    }
}
