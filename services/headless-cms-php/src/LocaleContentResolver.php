<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Resolves localized atelier lookbook copy with regional fallback chains and RTL directionality metadata.
 */
class LocaleContentResolver
{
    private const DEFAULT_LOCALE = 'en-US';

    /** @var array<string, string> */
    private array $fallbackMap = [
        'fr-CH' => 'fr-FR',
        'fr-CA' => 'fr-FR',
        'it-CH' => 'it-IT',
        'en-GB' => 'en-US',
        'ar-SA' => 'ar-AE',
    ];

    /** @var array<int, string> */
    private array $rtlPrefixes = ['ar', 'he', 'fa'];

    /**
     * @param array<string, array<string, string>> $translations
     * @param string $requestedLocale
     * @return array<string, mixed>
     */
    public function resolve(array $translations, string $requestedLocale): array
    {
        $candidates = [$requestedLocale];
        if (isset($this->fallbackMap[$requestedLocale])) {
            $candidates[] = $this->fallbackMap[$requestedLocale];
        }
        $candidates[] = self::DEFAULT_LOCALE;

        $resolvedLocale = self::DEFAULT_LOCALE;
        $content = [];

        foreach (array_unique($candidates) as $candidate) {
            if (isset($translations[$candidate]) && is_array($translations[$candidate])) {
                $resolvedLocale = $candidate;
                $content = $translations[$candidate];
                break;
            }
        }

        $languagePrefix = strtolower(explode('-', $resolvedLocale)[0]);

        return [
            'requested_locale' => $requestedLocale,
            'resolved_locale' => $resolvedLocale,
            'is_fallback' => $resolvedLocale !== $requestedLocale,
            'direction' => in_array($languagePrefix, $this->rtlPrefixes, true) ? 'rtl' : 'ltr',
            'content' => $content,
        ];
    }
}
