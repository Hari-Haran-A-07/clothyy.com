<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Determines watermark overlay opacity, placement, and raw TIFF download privileges per access tier.
 */
class ArchiveWatermarkPolicy
{
    /**
     * @return array{apply_watermark: bool, opacity: float, position: string, allow_raw_tiff: bool}
     */
    public function resolvePolicy(string $viewerTier, bool $isEmbargoed): array
    {
        $tier = strtoupper(trim($viewerTier));

        if ($tier === 'PRESS_TIER_1' && !$isEmbargoed) {
            return [
                'apply_watermark' => false,
                'opacity' => 0.0,
                'position' => 'none',
                'allow_raw_tiff' => true,
            ];
        }

        if ($tier === 'VIP_PATRON') {
            return [
                'apply_watermark' => true,
                'opacity' => 0.18,
                'position' => 'bottom-right',
                'allow_raw_tiff' => false,
            ];
        }

        return [
            'apply_watermark' => true,
            'opacity' => $isEmbargoed ? 0.65 : 0.35,
            'position' => 'diagonal-center',
            'allow_raw_tiff' => false,
        ];
    }
}
