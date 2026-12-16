<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\PressKitManifestBuilder;
use PHPUnit\Framework\TestCase;

class PressKitManifestBuilderTest extends TestCase
{
    private PressKitManifestBuilder $builder;

    protected function setUp(): void
    {
        $this->builder = new PressKitManifestBuilder();
    }

    public function testRestrictsNonTeaserAssetsWhileEmbargoIsActive(): void
    {
        $assets = [
            ['id' => 'IMG-01', 'clearance' => 'TEASER', 'url' => '/press/teaser.webp'],
            ['id' => 'IMG-02', 'clearance' => 'RUNWAY_FULL', 'url' => '/press/look-01.tiff'],
        ];

        $manifest = $this->builder->buildManifest(
            'PARIS-SS27',
            '2026-12-30T18:00:00Z',
            $assets,
            '2026-12-20T12:00:00Z'
        );

        $this->assertTrue($manifest['embargo_active']);
        $this->assertSame(1, $manifest['asset_count']);
        $this->assertSame('IMG-01', $manifest['assets'][0]['id']);
    }

    public function testReleasesFullPressKitAfterEmbargoWindow(): void
    {
        $assets = [
            ['id' => 'IMG-01', 'clearance' => 'TEASER', 'url' => '/press/teaser.webp'],
            ['id' => 'IMG-02', 'clearance' => 'RUNWAY_FULL', 'url' => '/press/look-01.tiff'],
        ];

        $manifest = $this->builder->buildManifest(
            'PARIS-SS27',
            '2026-12-30T18:00:00Z',
            $assets,
            '2026-12-31T09:00:00Z'
        );

        $this->assertFalse($manifest['embargo_active']);
        $this->assertSame(2, $manifest['asset_count']);
    }
}
