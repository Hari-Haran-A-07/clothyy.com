<?php
declare(strict_types=1);
/** @var string $salonCity */
/** @var string $salonAddress */
$salonCity = $salonCity ?? 'Paris — Place Vendôme';
$salonAddress = $salonAddress ?? '14 Place Vendôme, 75001 Paris';
?>
<section class="border-y border-amber-400/20 bg-neutral-950 px-6 py-16 text-stone-100 sm:px-10">
    <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
        <div class="max-w-2xl">
            <p class="text-[11px] font-semibold tracking-[0.28em] uppercase text-amber-300">
                Private Client Concierge
            </p>
            <h2 class="mt-2 font-serif text-3xl font-light text-white sm:text-4xl">
                Reserve a Bespoke Fitting at <?= htmlspecialchars($salonCity, ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-stone-300">
                Experience archival pieces in complete privacy with our master couturiers, bespoke embroidery artisans, and tailored chauffeur transfers at <?= htmlspecialchars($salonAddress, ENT_QUOTES, 'UTF-8') ?>.
            </p>
        </div>

        <div class="flex shrink-0 flex-wrap gap-4">
            <a
                href="/concierge/book"
                class="border border-amber-300 bg-amber-200 px-7 py-3.5 text-xs font-semibold tracking-[0.22em] uppercase text-neutral-950 transition hover:bg-amber-100"
            >
                Request Appointment
            </a>
            <a
                href="/concierge/virtual-fitting"
                class="border border-stone-600 px-7 py-3.5 text-xs font-semibold tracking-[0.22em] uppercase text-stone-100 transition hover:border-amber-200 hover:text-amber-200"
            >
                Virtual Salon
            </a>
        </div>
    </div>
</section>
