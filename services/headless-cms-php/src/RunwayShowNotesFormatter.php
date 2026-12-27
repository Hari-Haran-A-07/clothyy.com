<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Formats structured Paris/Milan runway show notes and editorial credits for headless CMS pages.
 */
class RunwayShowNotesFormatter
{
    /**
     * @param array<string, mixed> $credits
     * @return array<string, string|int>
     */
    public function formatProgramCredits(array $credits): array
    {
        $director = trim((string) ($credits['creative_director'] ?? 'Atelier Collective'));
        $venue = trim((string) ($credits['venue'] ?? 'Grand Palais, Paris'));
        $soundtrack = trim((string) ($credits['soundtrack'] ?? 'Live Chamber Ensemble'));
        $lookCount = max(1, (int) ($credits['look_count'] ?? 1));
        $season = strtoupper(trim((string) ($credits['season'] ?? 'FW26')));

        return [
            'season_badge' => $season,
            'headline' => sprintf('%s — %d Runway Silhouettes', $season, $lookCount),
            'byline' => sprintf('Directed by %s at %s', $director, $venue),
            'soundtrack' => $soundtrack,
            'look_count' => $lookCount,
        ];
    }
}
