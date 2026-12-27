<?php
declare(strict_types=1);
/** @var array<int, array{look_number: string, title: string, textile: string, image_url: string, edition_label: string}> $looks */
$looks = $looks ?? [];
?>
<section class="bg-stone-50 px-6 py-16 sm:px-10">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 flex items-end justify-between border-b border-stone-200 pb-4">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.25em] uppercase text-stone-500">Curated Plates</p>
                <h2 class="mt-1 font-serif text-3xl font-light text-neutral-950">Runway Silhouettes</h2>
            </div>
            <span class="text-xs tracking-widest uppercase text-stone-500"><?= count($looks) ?> Looks</span>
        </div>

        <div class="grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <?php foreach ($looks as $look): ?>
                <article class="group flex flex-col">
                    <div class="relative aspect-[3/4] w-full overflow-hidden bg-stone-200">
                        <img
                            src="<?= htmlspecialchars($look['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($look['title'], ENT_QUOTES, 'UTF-8') ?>"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        />
                        <span class="absolute left-3 top-3 bg-neutral-950/85 px-2.5 py-1 text-[10px] font-medium tracking-[0.2em] uppercase text-stone-100">
                            <?= htmlspecialchars($look['look_number'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <div class="mt-4 flex items-baseline justify-between gap-2">
                        <h3 class="font-serif text-lg text-neutral-950 group-hover:underline">
                            <?= htmlspecialchars($look['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>
                        <span class="shrink-0 text-[10px] tracking-[0.15em] uppercase text-amber-700">
                            <?= htmlspecialchars($look['edition_label'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <p class="mt-1 text-xs tracking-wide text-stone-500">
                        <?= htmlspecialchars($look['textile'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
