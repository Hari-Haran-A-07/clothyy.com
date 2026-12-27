<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\CollectionColorwayMapper;
use PHPUnit\Framework\TestCase;

class CollectionColorwayMapperTest extends TestCase
{
    public function testResolvesTailwindSwatchTokensAndFallsBackToNoir(): void
    {
        $mapper = new CollectionColorwayMapper();

        $champagne = $mapper->resolveSwatch(' Champagne ');
        $this->assertSame('Champagne Gold', $champagne['label']);
        $this->assertSame('bg-amber-200', $champagne['tailwind_bg']);
        $this->assertSame('text-amber-950', $champagne['tailwind_text']);

        $fallback = $mapper->resolveSwatch('unknown-color');
        $this->assertSame('Obsidian Noir', $fallback['label']);
        $this->assertSame('bg-neutral-950', $fallback['tailwind_bg']);
    }
}
