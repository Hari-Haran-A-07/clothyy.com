<?php
declare(strict_types=1);
/** @var array<int, array{id: string, title: string, clearance: string, format: string, size_mb: string, url: string}> $assets */
/** @var bool $embargoActive */
$assets = $assets ?? [];
$embargoActive = $embargoActive ?? false;
?>
<div class="overflow-hidden border border-stone-200 bg-white">
    <div class="flex items-center justify-between border-b border-stone-200 bg-stone-100 px-6 py-4">
        <h3 class="font-serif text-lg text-neutral-950">Press Kit &amp; High-Resolution Plates</h3>
        <span class="px-2.5 py-1 text-[10px] font-semibold tracking-[0.2em] uppercase <?= $embargoActive ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' ?>">
            <?= $embargoActive ? 'Embargo Active' : 'Cleared for Press' ?>
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-left text-xs">
            <thead class="bg-stone-50 text-[10px] font-semibold tracking-[0.2em] uppercase text-stone-500">
                <tr>
                    <th class="px-6 py-3">Asset ID</th>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Clearance</th>
                    <th class="px-6 py-3">Format</th>
                    <th class="px-6 py-3 text-right">Download</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 bg-white text-stone-700">
                <?php foreach ($assets as $asset): ?>
                    <tr class="transition hover:bg-stone-50/80">
                        <td class="px-6 py-4 font-mono text-[11px] text-neutral-900"><?= htmlspecialchars($asset['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="px-6 py-4 font-medium text-neutral-900"><?= htmlspecialchars($asset['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="px-6 py-4 uppercase tracking-wider text-stone-500"><?= htmlspecialchars($asset['clearance'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($asset['format'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($asset['size_mb'], ENT_QUOTES, 'UTF-8') ?>)</td>
                        <td class="px-6 py-4 text-right">
                            <a href="<?= htmlspecialchars($asset['url'], ENT_QUOTES, 'UTF-8') ?>" class="font-semibold tracking-[0.15em] uppercase text-neutral-950 underline decoration-amber-500 underline-offset-4 hover:text-amber-700">
                                Download
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
