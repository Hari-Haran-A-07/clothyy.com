<?php
declare(strict_types=1);
/** @var string $seasonLabel */
/** @var string $headline */
/** @var string $summary */
/** @var string $heroImageUrl */
/** @var string $ctaHref */
?>
<section class="relative overflow-hidden bg-neutral-950 text-stone-100">
    <div class="mx-auto grid max-w-7xl grid-cols-1 lg:grid-cols-12">
        <div class="flex flex-col justify-center px-6 py-16 sm:px-10 lg:col-span-6 lg:py-24">
            <span class="mb-4 inline-block text-xs font-semibold tracking-[0.3em] uppercase text-amber-300">
                <?= htmlspecialchars($seasonLabel ?? 'Autumn / Winter 2026', ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h1 class="font-serif text-4xl font-light leading-tight tracking-tight text-stone-50 sm:text-5xl lg:text-6xl">
                <?= htmlspecialchars($headline ?? 'Sculpted Silk & Midnight Architecture', ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <p class="mt-6 max-w-xl text-sm leading-relaxed text-stone-300 sm:text-base">
                <?= htmlspecialchars($summary ?? 'Hand-draped in our Rue Cambon atelier in numbered archive editions.', ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="mt-10 flex flex-wrap items-center gap-4">
                <a
                    href="<?= htmlspecialchars($ctaHref ?? '/lookbook/fw26', ENT_QUOTES, 'UTF-8') ?>"
                    class="inline-flex items-center justify-center bg-amber-200 px-7 py-3.5 text-xs font-semibold tracking-[0.22em] uppercase text-neutral-950 transition hover:bg-amber-100"
                >
                    Explore Lookbook
                </a>
                <a
                    href="/runway/live"
                    class="inline-flex items-center justify-center border border-stone-500/70 px-7 py-3.5 text-xs font-semibold tracking-[0.22em] uppercase text-stone-100 backdrop-blur-sm transition hover:border-amber-200 hover:text-amber-200"
                >
                    Watch Runway Film
                </a>
            </div>
        </div>

        <div class="relative aspect-[4/5] w-full overflow-hidden lg:col-span-6 lg:aspect-auto lg:min-h-[640px]">
            <img
                src="<?= htmlspecialchars($heroImageUrl ?? 'https://cdn.clothyy.com/fw26/hero.avif', ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($headline ?? 'Couture Runway Look', ENT_QUOTES, 'UTF-8') ?>"
                class="h-full w-full object-cover object-center transition duration-700 hover:scale-105"
            />
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-neutral-950/60 via-transparent to-transparent"></div>
        </div>
    </div>
</section>
