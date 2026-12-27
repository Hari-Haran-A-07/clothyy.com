<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Builds OpenGraph and Twitter Card meta attribute dictionaries for couture capsule lookbooks.
 */
class MetaOpenGraphBuilder
{
    /**
     * @return array<string, string>
     */
    public function buildTags(
        string $title,
        string $description,
        string $canonicalUrl,
        string $heroImageUrl,
        string $locale = 'en_US'
    ): array {
        $trimmedDesc = mb_strlen($description) > 160
            ? rtrim(mb_substr($description, 0, 157)) . '...'
            : $description;

        return [
            'og:type' => 'article',
            'og:site_name' => 'Clothyy Haute Couture',
            'og:title' => trim($title),
            'og:description' => $trimmedDesc,
            'og:url' => $canonicalUrl,
            'og:image' => $heroImageUrl,
            'og:locale' => $locale,
            'twitter:card' => 'summary_large_image',
            'twitter:title' => trim($title),
            'twitter:description' => $trimmedDesc,
            'twitter:image' => $heroImageUrl,
        ];
    }
}
