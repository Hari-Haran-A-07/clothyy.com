<?php
declare(strict_types=1);
/** @var string $eventName */
/** @var string $countdownLabel */
/** @var string $localShowTime */
$eventName = $eventName ?? 'Paris Haute Couture Live Runway';
$countdownLabel = $countdownLabel ?? '02d 14h 30m';
$localShowTime = $localShowTime ?? '20:00 CET';
?>
<div class="border-b border-amber-300/20 bg-neutral-950 px-4 py-2.5 text-stone-100">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-6 gap-y-1 text-[11px] tracking-[0.2em] uppercase">
        <span class="flex items-center gap-2 font-semibold text-amber-300">
            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-300"></span>
            <?= htmlspecialchars($eventName, ENT_QUOTES, 'UTF-8') ?>
        </span>
        <span class="font-mono tabular-nums text-stone-200">
            Starts in <?= htmlspecialchars($countdownLabel, ENT_QUOTES, 'UTF-8') ?>
        </span>
        <span class="text-stone-400">
            <?= htmlspecialchars($localShowTime, ENT_QUOTES, 'UTF-8') ?>
        </span>
        <a href="/runway/rsvp" class="font-semibold text-amber-200 underline underline-offset-4 hover:text-white">
            Reserve Seat
        </a>
    </div>
</div>
