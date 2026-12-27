<?php
declare(strict_types=1);
/** @var array{designer_name: string, atelier_city: string, founded_year: ?int, specialties: array<int, string>, curator_note: string} $spotlight */
$spotlight = $spotlight ?? [
    'designer_name' => 'Élodie Laurent',
    'atelier_city' => 'Paris',
    'founded_year' => 2019,
    'specialties' => ['Bias-Cut Silk', 'Architectural Tailoring'],
    'curator_note' => 'Combining classical Parisian draping with contemporary monochrome minimalism.',
];
?>
<aside class="border border-stone-200 bg-white p-8 shadow-sm sm:p-10">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-stone-100 pb-6">
        <div>
            <p class="text-[10px] font-semibold tracking-[0.28em] uppercase text-amber-700">Maison Spotlight</p>
            <h3 class="mt-1 font-serif text-2xl text-neutral-950">
                <?= htmlspecialchars($spotlight['designer_name'], ENT_QUOTES, 'UTF-8') ?>
            </h3>
        </div>
        <div class="text-right text-xs uppercase tracking-[0.18em] text-stone-500">
            <span><?= htmlspecialchars($spotlight['atelier_city'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php if (!empty($spotlight['founded_year'])): ?>
                <span class="mx-1.5">&middot;</span>
                <span>Est. <?= (int) $spotlight['founded_year'] ?></span>
            <?php endif; ?>
        </div>
    </div>

    <p class="mt-6 text-sm leading-relaxed text-stone-700">
        <?= htmlspecialchars($spotlight['curator_note'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <div class="mt-6 flex flex-wrap gap-2">
        <?php foreach ($spotlight['specialties'] as $specialty): ?>
            <span class="border border-stone-300 bg-stone-50 px-3 py-1 text-[11px] font-medium tracking-[0.12em] uppercase text-stone-700">
                <?= htmlspecialchars($specialty, ENT_QUOTES, 'UTF-8') ?>
            </span>
        <?php endforeach; ?>
    </div>
</aside>
