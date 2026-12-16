<section id="apis" x-data="{ paused: false }" class="relative py-20 bg-ink-100 dark:bg-ink-950 text-ink-900 dark:text-ink-50 overflow-hidden">
    <div class="container mx-auto px-6 max-w-7xl">
        <x-landing.section-heading
            eyebrow="Integrations"
            title="APIs I've connected in <span class='gradient-text'>production</span>"
            subtitle="Payments, messaging, KYC, POS, custom protocols — if it has docs, I've shipped it." />
    </div>

    <div class="flex justify-center mb-6">
        <button type="button"
                @click="paused = !paused"
                class="inline-flex items-center gap-2 px-4 min-h-11 rounded-full text-sm font-semibold bg-white dark:bg-ink-900 ring-1 ring-ink-200 dark:ring-ink-700 text-ink-700 dark:text-ink-200 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors focus-ring">
            <svg x-show="!paused" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6 4h3v12H6zM11 4h3v12h-3z"/></svg>
            <svg x-show="paused" x-cloak class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6 4l10 6-10 6z"/></svg>
            <span x-text="paused ? 'Play logos' : 'Pause logos'">Pause logos</span>
        </button>
    </div>

    <div class="marquee-wrapper relative overflow-hidden mask-fade" :class="paused && 'is-paused'">
        <div class="marquee-track flex items-center gap-8 w-max">
            @php
                // Two passes for a seamless loop; the second is hidden from assistive tech.
                $logoName = fn ($path) => \Illuminate\Support\Str::headline(preg_replace('/[-_ ]?logo$/i', '', pathinfo($path, PATHINFO_FILENAME)));
            @endphp
            @foreach ([false, true] as $isCopy)
            @foreach ($logos as $logo)
                <div style="background:#fff;" @if ($isCopy) aria-hidden="true" @endif
                     class="shrink-0 h-24 w-44 px-5 flex items-center justify-center rounded-2xl ring-1 ring-ink-200 dark:ring-white/10 hover:ring-brand-700 transition-all hover:-translate-y-1 hover:shadow-xl dark:shadow-md">
                    <img src="{{ Storage::url($logo) }}"
                         alt="{{ $isCopy ? '' : $logoName($logo) }}"
                         loading="lazy"
                         decoding="async"
                         class="h-14 max-w-[140px] object-contain">
                </div>
            @endforeach
            @endforeach
        </div>
    </div>
</section>

<style>
    .mask-fade {
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
                mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    }
</style>
