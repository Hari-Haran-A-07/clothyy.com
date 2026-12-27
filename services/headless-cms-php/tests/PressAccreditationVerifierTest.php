<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\PressAccreditationVerifier;
use PHPUnit\Framework\TestCase;

class PressAccreditationVerifierTest extends TestCase
{
    public function testGrantsFrontRowAndBackstageForSignedTierOnePress(): void
    {
        $verifier = new PressAccreditationVerifier();
        $result = $verifier->verifyCredentials('PRS-2026-VOG', 'TIER_1_PUBLICATION', true);

        $this->assertTrue($result['accredited']);
        $this->assertSame('FRONT_ROW_PRESS', $result['seating_zone']);
        $this->assertTrue($result['backstage_access']);
        $this->assertTrue($result['embargo_clearance']);
    }

    public function testRejectsUnsignedNdaOrMalformedBadge(): void
    {
        $verifier = new PressAccreditationVerifier();

        $noNda = $verifier->verifyCredentials('PRS-2026-VOG', 'TIER_1_PUBLICATION', false);
        $this->assertFalse($noNda['accredited']);
        $this->assertSame('DENIED', $noNda['seating_zone']);

        $badBadge = $verifier->verifyCredentials('INVALID', 'DIGITAL_EDITORIAL', true);
        $this->assertFalse($badBadge['accredited']);
    }
}
