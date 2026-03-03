@props([
    'tag' => 'div',
])

@if($tag === 'article')
    <article :class="globalPulse ? 'animate-pulse' : ''" {{ $attributes }}>
        {{ $slot }}
    </article>
@else
    <div :class="globalPulse ? 'animate-pulse' : ''" {{ $attributes }}>
        {{ $slot }}
    </div>
@endif
