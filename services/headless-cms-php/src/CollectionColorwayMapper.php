<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Maps seasonal couture colorways to atelier labels, hex swatches, and Tailwind CSS utility classes.
 */
class CollectionColorwayMapper
{
    /** @var array<string, array{label: string, hex: string, tailwind_bg: string, tailwind_text: string}> */
    private array $palette = [
        'noir' => [
            'label' => 'Obsidian Noir',
            'hex' => '#0A0A0A',
            'tailwind_bg' => 'bg-neutral-950',
            'tailwind_text' => 'text-neutral-50',
        ],
        'ivory' => [
            'label' => 'Silk Ivory',
            'hex' => '#F7F4EF',
            'tailwind_bg' => 'bg-stone-100',
            'tailwind_text' => 'text-stone-900',
        ],
        'champagne' => [
            'label' => 'Champagne Gold',
            'hex' => '#D4AF37',
            'tailwind_bg' => 'bg-amber-200',
            'tailwind_text' => 'text-amber-950',
        ],
        'bordeaux' => [
            'label' => 'Atelier Bordeaux',
            'hex' => '#5C1824',
            'tailwind_bg' => 'bg-rose-950',
            'tailwind_text' => 'text-rose-50',
        ],
        'emerald' => [
            'label' => 'Vendome Emerald',
            'hex' => '#0E3B2E',
            'tailwind_bg' => 'bg-emerald-950',
            'tailwind_text' => 'text-emerald-50',
        ],
    ];

    /**
     * @return array{label: string, hex: string, tailwind_bg: string, tailwind_text: string}
     */
    public function resolveSwatch(string $colorKey): array
    {
        $key = strtolower(trim($colorKey));
        return $this->palette[$key] ?? $this->palette['noir'];
    }
}
