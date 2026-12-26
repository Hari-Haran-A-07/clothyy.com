<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\ArchiveRedirectMapper;
use PHPUnit\Framework\TestCase;

class ArchiveRedirectMapperTest extends TestCase
{
    private ArchiveRedirectMapper $mapper;

    protected function setUp(): void
    {
        $this->mapper = new ArchiveRedirectMapper();
    }

    public function testResolvesChainedSeasonalRedirectsAndRetiredSlugs(): void
    {
        $this->mapper->registerRedirect('/lookbook/fw24-velvet', '/lookbook/archive-velvet', 301);
        $this->mapper->registerRedirect('/lookbook/archive-velvet', '/lookbook/heritage-velvet-collection', 308);
        $this->mapper->registerRetiredSlug('/lookbook/sample-sale-2023');

        $chained = $this->mapper->resolve('lookbook/fw24-velvet/');
        $this->assertTrue($chained['matched']);
        $this->assertSame(308, $chained['status']);
        $this->assertSame('/lookbook/heritage-velvet-collection', $chained['target_slug']);
        $this->assertSame(2, $chained['hops']);

        $retired = $this->mapper->resolve('/lookbook/sample-sale-2023');
        $this->assertTrue($retired['matched']);
        $this->assertSame(410, $retired['status']);
        $this->assertNull($retired['target_slug']);
    }

    public function testDetectsRedirectLoopsSafely(): void
    {
        $this->mapper->registerRedirect('/a', '/b');
        $this->mapper->registerRedirect('/b', '/a');

        $loopResult = $this->mapper->resolve('/a');
        $this->assertFalse($loopResult['matched']);
        $this->assertSame(508, $loopResult['status']);
    }
}
