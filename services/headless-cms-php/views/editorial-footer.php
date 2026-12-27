<?php
declare(strict_types=1);
/** @var array<int, string> $flagships */
$flagships = $flagships ?? ['Paris', 'Milan', 'London', 'Tokyo', 'New York'];
?>
<footer class="border-t border-stone-200 bg-neutral-950 px-6 py-16 text-stone-300 sm:px-10">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 md:grid-cols-4">
        <div class="md:col-span-2">
            <span class="font-serif text-2xl tracking-[0.28em] uppercase text-white">Clothyy</span>
            <p class="mt-4 max-w-md text-xs leading-relaxed text-stone-400">
                Haute couture editorial archive, bespoke salon appointments, and cryptographically verified garment provenance across global fashion capitals.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <?php foreach ($flagships as $city): ?>
                    <span class="border border-stone-700 px-3 py-1 text-[10px] tracking-[0.2em] uppercase text-stone-300">
                        <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <h4 class="text-[11px] font-semibold tracking-[0.22em] uppercase text-amber-200">Maison</h4>
            <ul class="mt-4 space-y-2.5 text-xs text-stone-400">
                <li><a href="/lookbooks" class="transition hover:text-white">Seasonal Lookbooks</a></li>
                <li><a href="/archives" class="transition hover:text-white">Heritage Archives</a></li>
                <li><a href="/press" class="transition hover:text-white">Press Accreditation</a></li>
                <li><a href="/sustainability" class="transition hover:text-white">Textile Traceability</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-[11px] font-semibold tracking-[0.22em] uppercase text-amber-200">Private Dispatch</h4>
            <form action="/newsletter/subscribe" method="post" class="mt-4 flex flex-col gap-3">
                <input
                    type="email"
                    name="email"
                    required
                    placeholder="patron@domain.com"
                    class="border border-stone-700 bg-neutral-900 px-3.5 py-2.5 text-xs text-white placeholder-stone-500 focus:border-amber-300 focus:outline-none"
                />
                <button
                    type="submit"
                    class="bg-stone-100 px-4 py-2.5 text-[11px] font-semibold tracking-[0.2em] uppercase text-neutral-950 transition hover:bg-amber-200"
                >
                    Join Archive List
                </button>
            </form>
        </div>
    </div>

    <div class="mx-auto mt-12 flex max-w-7xl flex-col items-center justify-between gap-4 border-t border-stone-800 pt-8 text-[11px] tracking-widest uppercase text-stone-500 sm:flex-row">
        <span>&copy; 2026 Clothyy Luxury Group</span>
        <span>All Provenance Records ZKP &amp; NFC Sealed</span>
    </div>
</footer>
