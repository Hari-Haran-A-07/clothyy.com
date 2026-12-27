<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\EmbargoScheduleValidator;
use PHPUnit\Framework\TestCase;

class EmbargoScheduleValidatorTest extends TestCase
{
    private EmbargoScheduleValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new EmbargoScheduleValidator();
    }

    public function testResolvesPhasesAndEnforcesRoleVisibility(): void
    {
        $press = 1000;
        $vip = 2000;
        $pub = 3000;

        $this->assertSame('INTERNAL_DRAFT', $this->validator->resolveAccessPhase(500, $press, $vip, $pub));
        $this->assertSame('PRESS_EMBARGO_PREVIEW', $this->validator->resolveAccessPhase(1500, $press, $vip, $pub));
        $this->assertSame('VIP_EARLY_ACCESS', $this->validator->resolveAccessPhase(2500, $press, $vip, $pub));
        $this->assertSame('PUBLIC_LIVE', $this->validator->resolveAccessPhase(3500, $press, $vip, $pub));

        $this->assertTrue($this->validator->canRoleView('PRESS_EMBARGO_PREVIEW', 'PRESS'));
        $this->assertFalse($this->validator->canRoleView('PRESS_EMBARGO_PREVIEW', 'VIP_PATRON'));
        $this->assertTrue($this->validator->canRoleView('VIP_EARLY_ACCESS', 'VIP_PATRON'));
    }

    public function testThrowsOnMisorderedSchedule(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->resolveAccessPhase(1000, 3000, 2000, 4000);
    }
}
