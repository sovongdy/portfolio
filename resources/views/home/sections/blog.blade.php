<section id="blog" data-section="blog" class="scroll-mt-32 mt-20">
    <x-home.section-header
        title="Blog"
        subtitle="Thoughts, notes, and lessons from my work."
    />

        @php
        $blogThemes = [
        'border-sky-100/90 bg-gradient-to-br from-sky-50/95 via-white to-cyan-50/75 dark:border-slate-700
        dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-sky-950/40',
        'border-indigo-100/90 bg-gradient-to-br from-indigo-50/90 via-white to-violet-50/70 dark:border-slate-700
        dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-indigo-950/40',
        'border-emerald-100/90 bg-gradient-to-br from-emerald-50/95 via-white to-teal-50/75 dark:border-slate-700
        dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-emerald-950/40',
        'border-amber-100/90 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/70 dark:border-slate-700
        dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-amber-950/40',
        'border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-pink-50/70 dark:border-slate-700
        dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-rose-950/40',
        ];
        @endphp

        @forelse($posts->chunk(3) as $postRow)
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            @foreach($postRow as $post)
            @php
            $seed = ($post->id ?? '') . '|' . ($post->title ?? '');
            $themeIndex = intval(sprintf('%u', crc32($seed))) % count($blogThemes);
            $blogCardTheme = $blogThemes[$themeIndex];
            @endphp
            <x-home.pulse-box
                tag="article"
                class="relative overflow-hidden rounded-3xl border p-5 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur-xl {{ $blogCardTheme }} transition-transform duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="pointer-events-none absolute -right-8 -top-8 h-20 w-20 rounded-full bg-white/70 blur-2xl">
                </div>
                <div class="pointer-events-none absolute -bottom-8 -left-8 h-20 w-20 rounded-full bg-white/60 blur-2xl">
                </div>
                <p class="text-xs uppercase tracking-[0.16em] text-slate-500">
                    {{ optional($post->published_at)->format('M d, Y') }}</p>
                <h3 class="mt-2 text-xl font-semibold tracking-tight">{{ $post->title }}</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $post->excerpt }}</p>
                <a href="{{ route('blog.show', $post) }}"
                    class="mt-4 inline-block text-sm font-medium text-slate-800 hover:text-black">Read article</a>
            </x-home.pulse-box>
            @endforeach
        </div>
        @empty
            <x-home.empty-state message="Blog entries will appear here after you add them from admin panel." />
        @endforelse
    </section>
