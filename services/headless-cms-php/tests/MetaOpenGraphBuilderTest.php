<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\MetaOpenGraphBuilder;
use PHPUnit\Framework\TestCase;

class MetaOpenGraphBuilderTest extends TestCase
{
    public function testBuildsOpenGraphAndTwitterTagsWithTruncatedDescription(): void
    {
        $builder = new MetaOpenGraphBuilder();
        $longDesc = str_repeat('Hand-embroidered Lyon velvet evening cape crafted in Rue Cambon. ', 4);

        $tags = $builder->buildTags(
            'Autumn Horizon Capsule',
            $longDesc,
            'https://clothyy.com/lookbook/autumn-horizon',
            'https://cdn.clothyy.com/fw26/hero.avif',
            'fr_FR'
        );

        $this->assertSame('Clothyy Haute Couture', $tags['og:site_name']);
        $this->assertSame('summary_large_image', $tags['twitter:card']);
        $this->assertSame('fr_FR', $tags['og:locale']);
        $this->assertLessThanOrEqual(160, mb_strlen($tags['og:description']));
        $this->assertStringEndsWith('...', $tags['og:description']);
    }
}
