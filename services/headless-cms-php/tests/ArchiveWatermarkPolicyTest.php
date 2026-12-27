<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\ArchiveWatermarkPolicy;
use PHPUnit\Framework\TestCase;

class ArchiveWatermarkPolicyTest extends TestCase
{
    public function testPermitsUnwatermarkedRawTiffForPostEmbargoTierOnePress(): void
    {
        $policy = new ArchiveWatermarkPolicy();
        $result = $policy->resolvePolicy('PRESS_TIER_1', false);

        $this->assertFalse($result['apply_watermark']);
        $this->assertTrue($result['allow_raw_tiff']);
        $this->assertSame(0.0, $result['opacity']);
    }

    public function testAppliesHeavyDiagonalWatermarkDuringEmbargoForPublic(): void
    {
        $policy = new ArchiveWatermarkPolicy();
        $result = $policy->resolvePolicy('PUBLIC', true);

        $this->assertTrue($result['apply_watermark']);
        $this->assertSame(0.65, $result['opacity']);
        $this->assertSame('diagonal-center', $result['position']);
        $this->assertFalse($result['allow_raw_tiff']);
    }
}
