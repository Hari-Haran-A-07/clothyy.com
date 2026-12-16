<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Assembles press kit manifest payloads for runway lookbooks with embargo gating.
 */
class PressKitManifestBuilder
{
    /**
     * @param string $collectionCode
     * @param string $embargoReleaseIso
     * @param array<int, array<string, mixed>> $assets
     * @param string $currentTimeIso
     * @return array<string, mixed>
     */
    public function buildManifest(
        string $collectionCode,
        string $embargoReleaseIso,
        array $assets,
        string $currentTimeIso
    ): array {
        $embargoTs = strtotime($embargoReleaseIso);
        $nowTs = strtotime($currentTimeIso);
        $isEmbargoed = $embargoTs !== false && $nowTs !== false && $nowTs < $embargoTs;

        $visibleAssets = array_values(array_filter(
            $assets,
            static function (array $asset) use ($isEmbargoed): bool {
                $tier = $asset['clearance'] ?? 'PUBLIC';
                if ($isEmbargoed) {
                    return $tier === 'TEASER';
                }
                return true;
            }
        ));

        return [
            'collection_code' => $collectionCode,
            'embargo_active' => $isEmbargoed,
            'embargo_release_at' => $embargoReleaseIso,
            'asset_count' => count($visibleAssets),
            'assets' => $visibleAssets,
        ];
    }
}
