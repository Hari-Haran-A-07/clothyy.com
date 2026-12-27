<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Extracts, normalizes, and weights taxonomy tags from haute couture editorial descriptions.
 */
class EditorialTagIndexer
{
    /** @var array<string, string> */
    private array $synonymMap = [
        'silk-satin' => 'mulberry-silk',
        'duchesse-silk' => 'mulberry-silk',
        'double-cashmere' => 'cashmere',
        'evening-gown' => 'eveningwear',
        'ballgown' => 'eveningwear',
        'tailored-suit' => 'bespoke-suiting',
    ];

    /**
     * @param array<int, string> $rawTags
     * @param string $seasonCode
     * @return array<int, string>
     */
    public function normalizeTags(array $rawTags, string $seasonCode = ''): array
    {
        $normalized = [];

        foreach ($rawTags as $tag) {
            $slug = strtolower(trim($tag));
            $slug = (string) preg_replace('/[^a-z0-9]+/', '-', $slug);
            $slug = trim($slug, '-');

            if ($slug === '') {
                continue;
            }

            $canonical = $this->synonymMap[$slug] ?? $slug;
            $normalized[$canonical] = true;
        }

        if ($seasonCode !== '') {
            $seasonSlug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $seasonCode), '-'));
            if ($seasonSlug !== '') {
                $normalized[$seasonSlug] = true;
            }
        }

        $result = array_keys($normalized);
        sort($result);
        return $result;
    }
}
