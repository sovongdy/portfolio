@props([
    'title',
    'subtitle' => null,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'mx-auto max-w-3xl rounded-3xl p-8 text-center backdrop-blur-xl ' . $class]) }}>
    <h2 class="text-4xl font-extrabold tracking-tight">{{ $title }}</h2>
    @if($subtitle)
        <p class="mt-4 text-lg text-slate-700 dark:text-slate-300">{{ $subtitle }}</p>
    @endif
</div>
