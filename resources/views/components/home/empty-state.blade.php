@props([
    'message',
])

<p :class="globalPulse ? 'animate-pulse' : ''"
    {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-slate-300 bg-white/70 p-4 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-400']) }}>
    {{ $message }}
</p>
