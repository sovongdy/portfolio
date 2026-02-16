@extends('layouts.public')

@section('title', $post->title . ' | Blog')
@section('meta_description', $post->excerpt ?: $post->title)

@section('content')
    <article class="mx-auto max-w-3xl">
        @php
            $postImages = collect(preg_split('/[\r\n,]+/', (string) ($post->image_url ?? '')))
                ->map(fn ($url) => trim($url))
                ->filter()
                ->values();
        @endphp

        <header class="rounded-3xl border border-white/80 bg-white/80 px-6 py-7 shadow-[0_12px_35px_rgba(15,23,42,0.1)] backdrop-blur-xl md:px-8">
            <a
                href="{{ route('blog.index') }}"
                class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 transition hover:text-slate-800"
            >
                <span aria-hidden="true">&larr;</span>
                Back to blog
            </a>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-950 md:text-4xl">{{ $post->title }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500">
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">
                    {{ optional($post->published_at)->format('F d, Y') }}
                </span>
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">
                    {{ str_word_count(strip_tags($post->content)) }} words
                </span>
            </div>

            @if($post->excerpt)
                <p class="mt-5 border-l-4 border-sky-200 pl-4 text-lg leading-8 text-slate-700">{{ $post->excerpt }}</p>
            @endif
        </header>

        <section class="mt-6 rounded-3xl border border-white/80 bg-white/85 px-6 py-8 shadow-[0_12px_35px_rgba(15,23,42,0.08)] backdrop-blur-xl md:px-9">
            @php
                $content = $post->content ?? '';
                $hasHtml = str_contains($content, '<');
            @endphp
            <div class="text-[1.02rem] leading-8 text-slate-700
                [&_h2]:mt-8 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:tracking-tight [&_h2]:text-slate-900
                [&_h3]:mt-7 [&_h3]:text-xl [&_h3]:font-semibold [&_h3]:tracking-tight [&_h3]:text-slate-900
                [&_p]:my-4 [&_p]:break-words [&_p]:[overflow-wrap:anywhere]
                [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6
                [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6
                [&_li]:pl-1
                [&_blockquote]:my-6 [&_blockquote]:border-l-4 [&_blockquote]:border-slate-300 [&_blockquote]:bg-slate-50 [&_blockquote]:px-4 [&_blockquote]:py-3
                [&_a]:font-medium [&_a]:text-sky-700 [&_a]:underline hover:[&_a]:text-sky-900">
                {!! $hasHtml ? $content : nl2br(e($content)) !!}
            </div>
        </section>

        @if($postImages->isNotEmpty())
            <section
                class="mt-6 space-y-3"
                x-data="{ open: false, activeImage: '' }"
                @keydown.escape.window="open = false"
            >
                <button
                    type="button"
                    @click="activeImage = '{{ e($postImages->first()) }}'; open = true"
                    class="block w-full overflow-hidden rounded-3xl border border-white/80 bg-white/80 shadow-[0_12px_35px_rgba(15,23,42,0.1)] backdrop-blur-xl"
                >
                    <img
                        src="{{ $postImages->first() }}"
                        alt="{{ $post->title }}"
                        class="h-[260px] w-full object-cover transition duration-300 hover:scale-[1.02] md:h-[380px]"
                    >
                </button>

                @if($postImages->count() > 1)
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                        @foreach($postImages->slice(1, 6) as $image)
                            <button
                                type="button"
                                @click="activeImage = '{{ e($image) }}'; open = true"
                                class="block overflow-hidden rounded-2xl border border-white/80 bg-white/80 shadow-[0_8px_20px_rgba(15,23,42,0.08)] backdrop-blur-xl"
                            >
                                <img
                                    src="{{ $image }}"
                                    alt="{{ $post->title }} image"
                                    class="h-28 w-full object-cover transition duration-300 hover:scale-105 md:h-32"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif

                <div
                    x-show="open"
                    x-transition.opacity
                    @click.self="open = false"
                    class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/80 p-4"
                    style="display: none;"
                >
                    <div class="relative w-full max-w-5xl">
                        <button
                            type="button"
                            @click="open = false"
                            class="absolute -top-12 right-0 rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-white transition hover:bg-white/20"
                        >
                            Close
                        </button>
                        <img
                            :src="activeImage"
                            alt="{{ $post->title }} preview"
                            class="max-h-[85vh] w-full rounded-2xl border border-white/20 object-contain shadow-[0_20px_60px_rgba(0,0,0,0.4)]"
                        >
                    </div>
                </div>
            </section>
        @endif
    </article>
@endsection
