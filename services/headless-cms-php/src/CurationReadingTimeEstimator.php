<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Estimates editorial journal reading duration factoring in prose words, lookbook plates, and video reels.
 */
class CurationReadingTimeEstimator
{
    private const WORDS_PER_MINUTE = 210;
    private const SECONDS_PER_PLATE = 10;

    /**
     * @return array{minutes: int, label: string, word_count: int}
     */
    public function estimate(string $articleBody, int $lookbookPlates = 0, int $videoSeconds = 0): array
    {
        $cleanText = trim(strip_tags($articleBody));
        $wordCount = $cleanText === '' ? 0 : str_word_count($cleanText);

        $readingSeconds = ($wordCount / self::WORDS_PER_MINUTE) * 60;
        $totalSeconds = (int) ceil($readingSeconds + ($lookbookPlates * self::SECONDS_PER_PLATE) + $videoSeconds);
        $minutes = max(1, (int) ceil($totalSeconds / 60));

        return [
            'minutes' => $minutes,
            'label' => sprintf('%d min read', $minutes),
            'word_count' => $wordCount,
        ];
    }
}
