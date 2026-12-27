<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\LookbookPaginationCursor;
use PHPUnit\Framework\TestCase;

class LookbookPaginationCursorTest extends TestCase
{
    public function testRoundTripEncodingAndTamperRejection(): void
    {
        $cursorSvc = new LookbookPaginationCursor();
        $secret = 'ATELIER_CURSOR_HMAC_SECRET';

        $token = $cursorSvc->encode('LOOK-042', 42, $secret);
        $decoded = $cursorSvc->decode($token, $secret);

        $this->assertSame(['id' => 'LOOK-042', 'ord' => 42], $decoded);
        $this->assertNull($cursorSvc->decode($token, 'WRONG_SECRET'));
        $this->assertNull($cursorSvc->decode('tampered.token', $secret));
    }
}
