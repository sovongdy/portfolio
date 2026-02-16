@extends('layouts.public')

@section('title', ($profile->name ?? 'Profile') . ' | Blog')
@section('meta_description', 'Blog posts')

@section('content')
    <section class="max-w-3xl rounded-3xl border border-white/80 bg-white/70 p-8 shadow-[0_10px_35px_rgba(15,23,42,0.1)] backdrop-blur-xl">
        <h1 class="text-4xl font-extrabold tracking-tight">Blog</h1>
        <p class="mt-4 text-lg text-slate-700">Thoughts, notes, and lessons from my work.</p>
    </section>

    @php
        $blogThemes = [
            'border-sky-100/90 bg-gradient-to-br from-sky-50/95 via-white to-cyan-50/75 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-sky-950/40',
            'border-indigo-100/90 bg-gradient-to-br from-indigo-50/90 via-white to-violet-50/70 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-indigo-950/40',
            'border-emerald-100/90 bg-gradient-to-br from-emerald-50/95 via-white to-teal-50/75 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-emerald-950/40',
            'border-amber-100/90 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/70 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-amber-950/40',
            'border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-pink-50/70 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-rose-950/40',
        ];
    @endphp
    <section class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($posts as $post)
            @php
                $seed = ($post->id ?? '') . '|' . ($post->title ?? '');
                $themeIndex = intval(sprintf('%u', crc32($seed))) % count($blogThemes);
                $blogCardTheme = $blogThemes[$themeIndex];
            @endphp
            <article class="relative overflow-hidden rounded-3xl border p-6 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur-xl {{ $blogCardTheme }}">
                <div class="pointer-events-none absolute -right-8 -top-8 h-20 w-20 rounded-full bg-white/70 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-8 -left-8 h-20 w-20 rounded-full bg-white/60 blur-2xl"></div>
                <p class="text-xs uppercase tracking-[0.16em] text-slate-500">{{ optional($post->published_at)->format('M d, Y') }}</p>
                <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $post->title }}</h2>
                <p class="mt-4 text-sm leading-6 text-slate-600">{{ $post->excerpt }}</p>
                <a href="{{ route('blog.show', $post) }}" class="mt-5 inline-block text-sm font-medium text-slate-800 hover:text-black">Read article</a>
            </article>
        @empty
            <p class="text-slate-500">No published posts yet.</p>
        @endforelse
    </section>

    <div class="mt-10">
        {{ $posts->links() }}
    </div>
@endsection
