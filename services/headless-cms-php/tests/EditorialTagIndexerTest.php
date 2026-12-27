<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\EditorialTagIndexer;
use PHPUnit\Framework\TestCase;

class EditorialTagIndexerTest extends TestCase
{
    private EditorialTagIndexer $indexer;

    protected function setUp(): void
    {
        $this->indexer = new EditorialTagIndexer();
    }

    public function testNormalizesSynonymsDeduplicatesAndAppendsSeason(): void
    {
        $tags = $this->indexer->normalizeTags(
            ['  Silk Satin ', 'Duchesse Silk', 'Evening Gown', '  '],
            'FW26 Paris'
        );

        $this->assertSame(['eveningwear', 'fw26-paris', 'mulberry-silk'], $tags);
    }

    public function testHandlesEmptyInputGracefully(): void
    {
        $this->assertSame([], $this->indexer->normalizeTags(['', '---']));
    }
}
