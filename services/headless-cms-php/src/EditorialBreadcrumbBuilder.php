<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Generates UI breadcrumbs and Schema.org BreadcrumbList structured data for editorial navigation.
 */
class EditorialBreadcrumbBuilder
{
    /**
     * @param array<int, array{label: string, path: string}> $segments
     * @return array<string, mixed>
     */
    public function build(string $baseUrl, array $segments): array
    {
        $cleanBase = rtrim($baseUrl, '/');
        $items = [];
        $schemaItems = [];

        $allSegments = array_merge([['label' => 'Maison', 'path' => '/']], $segments);

        foreach ($allSegments as $index => $segment) {
            $url = $cleanBase . '/' . ltrim($segment['path'], '/');
            if ($segment['path'] === '/') {
                $url = $cleanBase . '/';
            }
            $isLast = ($index === count($allSegments) - 1);

            $items[] = [
                'label' => $segment['label'],
                'url' => $url,
                'current' => $isLast,
            ];

            $schemaItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $segment['label'],
                'item' => $url,
            ];
        }

        return [
            'trail' => $items,
            'schema_ld' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $schemaItems,
            ],
        ];
    }
}
