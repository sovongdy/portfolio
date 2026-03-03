@props([
    'label',
    'value' => '-',
    'iconClass' => '',
    'valueClass' => '',
])

<x-home.pulse-box class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
    <p class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
        <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg {{ $iconClass }}">
            {{ $slot }}
        </span>
        {{ $label }}
    </p>
    <p class="mt-2 font-medium text-slate-800 dark:text-slate-100 {{ $valueClass }}">
        {{ $value ?: '-' }}
    </p>
</x-home.pulse-box>
