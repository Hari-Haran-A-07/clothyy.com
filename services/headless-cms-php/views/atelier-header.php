<?php
declare(strict_types=1);
/** @var array<int, array{label: string, href: string, active?: bool}> $navLinks */
/** @var bool $isVipPatron */
$navLinks = $navLinks ?? [];
$isVipPatron = $isVipPatron ?? false;
?>
<header class="sticky top-0 z-50 border-b border-stone-200/80 bg-stone-50/90 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-10">
        <a href="/" class="font-serif text-2xl tracking-[0.25em] uppercase text-neutral-950">
            Clothyy
        </a>

        <nav class="hidden items-center gap-8 md:flex" aria-label="Primary Editorial Navigation">
            <?php foreach ($navLinks as $item): ?>
                <?php $activeClass = !empty($item['active']) ? 'text-neutral-950 border-b border-neutral-950 pb-0.5' : 'text-stone-600 hover:text-neutral-950'; ?>
                <a
                    href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                    class="text-xs font-medium tracking-[0.18em] uppercase transition-colors duration-200 <?= $activeClass ?>"
                >
                    <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-4">
            <?php if ($isVipPatron): ?>
                <span class="inline-flex items-center gap-1.5 border border-amber-400/50 bg-neutral-950 px-3 py-1 text-[10px] font-semibold tracking-[0.2em] uppercase text-amber-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                    Atelier Privé
                </span>
            <?php endif; ?>
            <a href="/concierge" class="border border-neutral-950 px-4 py-2 text-[11px] font-medium tracking-[0.2em] uppercase text-neutral-950 transition hover:bg-neutral-950 hover:text-stone-50">
                Book Salon
            </a>
        </div>
    </div>
</header>
