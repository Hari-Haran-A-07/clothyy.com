<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\EditorialBreadcrumbBuilder;
use PHPUnit\Framework\TestCase;

class EditorialBreadcrumbBuilderTest extends TestCase
{
    public function testBuildsTrailWithRootMaisonAndSchemaLd(): void
    {
        $builder = new EditorialBreadcrumbBuilder();
        $result = $builder->build('https://clothyy.com', [
            ['label' => 'Lookbooks', 'path' => '/lookbook'],
            ['label' => 'FW26 Paris', 'path' => '/lookbook/fw26-paris'],
        ]);

        $this->assertCount(3, $result['trail']);
        $this->assertSame('Maison', $result['trail'][0]['label']);
        $this->assertFalse($result['trail'][0]['current']);
        $this->assertTrue($result['trail'][2]['current']);
        $this->assertSame('BreadcrumbList', $result['schema_ld']['@type']);
        $this->assertSame(3, $result['schema_ld']['itemListElement'][2]['position']);
    }
}
