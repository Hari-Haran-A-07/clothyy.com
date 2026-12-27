<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\MediaSrcsetBuilder;
use PHPUnit\Framework\TestCase;

class MediaSrcsetBuilderTest extends TestCase
{
    public function testBuildsResponsiveSrcsetAcrossFourBreakpoints(): void
    {
        $builder = new MediaSrcsetBuilder();
        $result = $builder->buildResponsiveSet('https://cdn.clothyy.com/', '/lookbook/fw26/look-01.jpg', 'webp', 90);

        $this->assertSame('https://cdn.clothyy.com/lookbook/fw26/look-01.jpg?w=1440&fmt=webp&q=90', $result['src']);
        $this->assertStringContainsString('480w', $result['srcset']);
        $this->assertStringContainsString('2160w', $result['srcset']);
        $this->assertStringContainsString('fmt=webp&q=90', $result['srcset']);
    }
}
