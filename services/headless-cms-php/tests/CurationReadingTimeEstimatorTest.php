<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\CurationReadingTimeEstimator;
use PHPUnit\Framework\TestCase;

class CurationReadingTimeEstimatorTest extends TestCase
{
    public function testEstimatesReadingDurationWithPlatesAndRunwayVideo(): void
    {
        $estimator = new CurationReadingTimeEstimator();
        $prose = str_repeat('couture silk atelier ', 140); // 420 words (~2 min)

        $result = $estimator->estimate('<p>' . $prose . '</p>', lookbookPlates: 6, videoSeconds: 60);

        $this->assertSame(420, $result['word_count']);
        $this->assertSame(4, $result['minutes']);
        $this->assertSame('4 min read', $result['label']);
    }

    public function testEnforcesMinimumOneMinuteLabel(): void
    {
        $estimator = new CurationReadingTimeEstimator();
        $result = $estimator->estimate('Brief lookbook note.');

        $this->assertSame(1, $result['minutes']);
        $this->assertSame('1 min read', $result['label']);
    }
}
