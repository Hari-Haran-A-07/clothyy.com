<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Generates responsive AVIF/WebP srcset descriptors and sizes attributes for 4K runway lookbook photography.
 */
class MediaSrcsetBuilder
{
    /** @var array<int, int> */
    private array $breakpoints = [480, 960, 1440, 2160];

    /**
     * @param string $cdnBaseUrl
     * @param string $assetPath
     * @param string $format
     * @param int $quality
     * @return array<string, string>
     */
    public function buildResponsiveSet(
        string $cdnBaseUrl,
        string $assetPath,
        string $format = 'avif',
        int $quality = 85
    ): array {
        $base = rtrim($cdnBaseUrl, '/');
        $path = ltrim($assetPath, '/');
        $entries = [];

        foreach ($this->breakpoints as $width) {
            $entries[] = sprintf(
                '%s/%s?w=%d&fmt=%s&q=%d %dw',
                $base,
                $path,
                $width,
                $format,
                $quality,
                $width
            );
        }

        return [
            'src' => sprintf('%s/%s?w=1440&fmt=%s&q=%d', $base, $path, $format, $quality),
            'srcset' => implode(', ', $entries),
            'sizes' => '(max-width: 640px) 100vw, (max-width: 1280px) 50vw, 33vw',
        ];
    }
}
