<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\SeasonalArchiveFilter;
use PHPUnit\Framework\TestCase;

class SeasonalArchiveFilterTest extends TestCase
{
    public function testFiltersArchivesByCapitalDecadeAndLoanAvailability(): void
    {
        $filter = new SeasonalArchiveFilter();
        $archives = [
            ['id' => 'ARC-01', 'capital' => 'Paris', 'decade' => 2020, 'silhouette' => 'Cape', 'loan_available' => true],
            ['id' => 'ARC-02', 'capital' => 'Milan', 'decade' => 2020, 'silhouette' => 'Gown', 'loan_available' => true],
            ['id' => 'ARC-03', 'capital' => 'Paris', 'decade' => 2010, 'silhouette' => 'Cape', 'loan_available' => false],
        ];

        $matches = $filter->filter($archives, [
            'capital' => 'paris',
            'decade' => 2020,
            'loan_available' => true,
        ]);

        $this->assertCount(1, $matches);
        $this->assertSame('ARC-01', $matches[0]['id']);
    }
}
