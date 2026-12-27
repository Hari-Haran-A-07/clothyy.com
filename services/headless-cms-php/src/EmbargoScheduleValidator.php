<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Validates staggered editorial release gates across Press Preview, VIP Early Access, and Public Launch.
 */
class EmbargoScheduleValidator
{
    public function resolveAccessPhase(
        int $nowEpoch,
        int $pressPreviewEpoch,
        int $vipAccessEpoch,
        int $publicLaunchEpoch
    ): string {
        if ($pressPreviewEpoch > $vipAccessEpoch || $vipAccessEpoch > $publicLaunchEpoch) {
            throw new \InvalidArgumentException('Embargo schedule epochs must be chronologically ordered.');
        }

        if ($nowEpoch >= $publicLaunchEpoch) {
            return 'PUBLIC_LIVE';
        }
        if ($nowEpoch >= $vipAccessEpoch) {
            return 'VIP_EARLY_ACCESS';
        }
        if ($nowEpoch >= $pressPreviewEpoch) {
            return 'PRESS_EMBARGO_PREVIEW';
        }

        return 'INTERNAL_DRAFT';
    }

    public function canRoleView(string $phase, string $viewerRole): bool
    {
        $role = strtoupper($viewerRole);

        return match ($phase) {
            'PUBLIC_LIVE' => true,
            'VIP_EARLY_ACCESS' => in_array($role, ['ADMIN', 'PRESS', 'VIP_PATRON'], true),
            'PRESS_EMBARGO_PREVIEW' => in_array($role, ['ADMIN', 'PRESS'], true),
            default => $role === 'ADMIN',
        };
    }
}
