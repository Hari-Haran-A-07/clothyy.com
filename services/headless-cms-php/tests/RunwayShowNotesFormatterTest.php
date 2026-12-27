<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\RunwayShowNotesFormatter;
use PHPUnit\Framework\TestCase;

class RunwayShowNotesFormatterTest extends TestCase
{
    public function testFormatsProgramCreditsCleanly(): void
    {
        $formatter = new RunwayShowNotesFormatter();
        $result = $formatter->formatProgramCredits([
            'creative_director' => 'Élodie Laurent',
            'venue' => 'Palais de Tokyo',
            'soundtrack' => 'Orchestre de Paris',
            'look_count' => 42,
            'season' => 'ss27',
        ]);

        $this->assertSame('SS27', $result['season_badge']);
        $this->assertSame('SS27 — 42 Runway Silhouettes', $result['headline']);
        $this->assertSame('Directed by Élodie Laurent at Palais de Tokyo', $result['byline']);
        $this->assertSame(42, $result['look_count']);
    }
}
