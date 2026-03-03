<x-home.pulse-box
    tag="article"
    class="group relative overflow-hidden rounded-3xl border p-6 backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 {{ $cardTheme }}"
>
    <div class="pointer-events-none absolute -right-10 -top-10 h-24 w-24 rounded-full bg-white/75 blur-2xl"></div>
    <div class="pointer-events-none absolute -bottom-12 -left-10 h-24 w-24 rounded-full bg-white/70 blur-2xl"></div>

    <div class="relative z-10">
        <div class="flex items-start justify-between gap-3">
            <span
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-cyan-200/80 bg-white/80 text-cyan-600 dark:border-cyan-900/60 dark:bg-slate-800/70 dark:text-cyan-300">
                <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true">
                    <path
                        d="M12 2 2 7v6c0 5.55 3.84 10.74 10 12 6.16-1.26 10-6.45 10-12V7L12 2Zm0 2.18 7.5 3.75v5.07c0 4.5-3.01 8.74-7.5 9.9C7.51 21.74 4.5 17.5 4.5 13V7.93L12 4.18Zm-1 5.32v5l4 2 .75-1.23L12.5 13.5V9.5H11Z" />
                </svg>
            </span>
            <span
                class="rounded-full border border-emerald-200/80 bg-emerald-100/80 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                Verified
            </span>
        </div>

        <h4 class="mt-4 text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $certificate->title }}</h4>
        <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">{{ $certificate->issuer ?: 'Unknown issuer' }}</p>

        <div class="mt-4 flex flex-wrap gap-2 text-xs">
            @if($certificate->issued_at)
                <span
                    class="rounded-full border border-slate-200/80 bg-white/80 px-3 py-1 font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-300">Issued
                    {{ optional($certificate->issued_at)->format('M Y') }}</span>
            @endif
            @if($certificate->expires_at)
                <span
                    class="rounded-full border border-slate-200/80 bg-white/80 px-3 py-1 font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-300">Expires
                    {{ optional($certificate->expires_at)->format('M Y') }}</span>
            @endif
        </div>

        @if($certificate->credential_id)
            <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                Credential ID:
                <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $certificate->credential_id }}</span>
            </p>
        @endif

        @if($certificate->description)
            <p class="mt-4 line-clamp-3 break-words text-sm leading-6 text-slate-600 [overflow-wrap:anywhere] dark:text-slate-300">
                {{ $certificate->description }}
            </p>
        @endif

        @if($certificate->certificate_image_url || $certificate->credential_url)
            <button
                type="button"
                data-url="{{ $certificate->certificate_image_url ?: $certificate->credential_url }}"
                data-title="{{ $certificate->title }}"
                @click.prevent="openModal($el.dataset.url, $el.dataset.title)"
                class="mt-5 inline-flex items-center gap-2 rounded-full border border-cyan-300/70 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-600 transition hover:bg-cyan-500/15 dark:border-cyan-800/70 dark:bg-cyan-950/40 dark:text-cyan-300"
            >
                View Certificate
                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                    <path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3ZM5 5h6v2H7v10h10v-4h2v6H5V5Z" />
                </svg>
            </button>
        @endif
    </div>
</x-home.pulse-box>
