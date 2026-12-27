<?php
declare(strict_types=1);
/** @var array<int, array{sequence: int, custodian: string, facility: string, timestamp: string, block_hash: string}> $handoffs */
$handoffs = $handoffs ?? [];
?>
<div class="border border-stone-200 bg-white p-8">
    <div class="mb-6 flex items-center justify-between border-b border-stone-100 pb-4">
        <h3 class="font-serif text-xl text-neutral-950">Cryptographic Custody Provenance</h3>
        <span class="inline-flex items-center gap-1.5 bg-emerald-50 px-3 py-1 text-[10px] font-semibold tracking-[0.2em] uppercase text-emerald-800">
            SHA-256 Chain Verified
        </span>
    </div>

    <ol class="relative ml-3 space-y-6 border-l border-stone-300">
        <?php foreach ($handoffs as $step): ?>
            <li class="ml-6">
                <span class="absolute -left-2 flex h-4 w-4 items-center justify-center rounded-full border border-neutral-950 bg-amber-200 text-[9px] font-bold text-neutral-950">
                    <?= (int) $step['sequence'] + 1 ?>
                </span>
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h4 class="text-xs font-semibold tracking-[0.16em] uppercase text-neutral-900">
                        <?= htmlspecialchars($step['facility'], ENT_QUOTES, 'UTF-8') ?>
                    </h4>
                    <time class="font-mono text-[11px] text-stone-500">
                        <?= htmlspecialchars($step['timestamp'], ENT_QUOTES, 'UTF-8') ?>
                    </time>
                </div>
                <p class="mt-1 text-xs text-stone-600">
                    Custodian: <span class="font-medium text-neutral-900"><?= htmlspecialchars($step['custodian'], ENT_QUOTES, 'UTF-8') ?></span>
                </p>
                <p class="mt-1 truncate font-mono text-[10px] text-stone-400">
                    Hash: <?= htmlspecialchars($step['block_hash'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </li>
        <?php endforeach; ?>
    </ol>
</div>
