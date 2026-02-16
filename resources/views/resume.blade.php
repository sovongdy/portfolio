@extends('layouts.public')

@section('title', ($profile->name ?? 'Profile') . ' | Resume')
@section('meta_description', 'Professional timeline resume')

@section('content')
    <section class="max-w-3xl rounded-3xl border border-white/80 bg-white/70 p-8 shadow-[0_10px_35px_rgba(15,23,42,0.1)] backdrop-blur-xl">
        <h1 class="text-4xl font-extrabold tracking-tight">Resume Timeline</h1>
        <p class="mt-4 text-lg text-slate-700">
            {{ $profile->headline ?? 'Professional summary' }}
        </p>
    </section>

    <section class="mt-12">
        <div class="relative mx-auto max-w-5xl">
            <div class="absolute left-4 top-0 h-full w-px bg-slate-300/70 md:left-1/2"></div>

            <div class="space-y-8">
                @php
                    $timelineThemes = [
                        [
                            'card' => 'border-sky-100/90 bg-gradient-to-br from-sky-50/95 via-white to-cyan-50/75 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-sky-950/40',
                            'badge' => 'border-sky-200 bg-sky-100/80 text-sky-700 dark:border-sky-900/60 dark:bg-sky-950/50 dark:text-sky-300',
                            'icon' => 'bg-sky-500/10 text-sky-600 dark:bg-sky-500/20 dark:text-sky-300',
                            'dot' => 'bg-sky-500',
                        ],
                        [
                            'card' => 'border-indigo-100/90 bg-gradient-to-br from-indigo-50/90 via-white to-violet-50/70 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-indigo-950/45',
                            'badge' => 'border-indigo-200 bg-indigo-100/80 text-indigo-700 dark:border-indigo-900/60 dark:bg-indigo-950/50 dark:text-indigo-300',
                            'icon' => 'bg-indigo-500/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-300',
                            'dot' => 'bg-indigo-500',
                        ],
                        [
                            'card' => 'border-emerald-100/90 bg-gradient-to-br from-emerald-50/95 via-white to-teal-50/75 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-emerald-950/45',
                            'badge' => 'border-emerald-200 bg-emerald-100/80 text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300',
                            'icon' => 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300',
                            'dot' => 'bg-emerald-500',
                        ],
                        [
                            'card' => 'border-amber-100/90 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/70 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-amber-950/45',
                            'badge' => 'border-amber-200 bg-amber-100/80 text-amber-700 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-300',
                            'icon' => 'bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-300',
                            'dot' => 'bg-amber-500',
                        ],
                        [
                            'card' => 'border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-pink-50/70 dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-rose-950/45',
                            'badge' => 'border-rose-200 bg-rose-100/80 text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300',
                            'icon' => 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/20 dark:text-rose-300',
                            'dot' => 'bg-rose-500',
                        ],
                    ];
                @endphp
                @forelse($timeline as $index => $item)
                    @php
                        $isLeft = $index % 2 === 0;
                        $isExperience = $item['type'] === 'experience';
                        $seed = ($item['type'] ?? '') . '|' . ($item['title'] ?? '') . '|' . ($item['subtitle'] ?? '') . '|' . $index;
                        $themeIndex = intval(sprintf('%u', crc32($seed))) % count($timelineThemes);
                        $theme = $timelineThemes[$themeIndex];
                        $period = optional($item['start_date'])->format('M Y') . ' - ' .
                            ($item['is_current'] ? 'Present' : optional($item['end_date'])->format('M Y'));
                        $cardTheme = $theme['card'];
                        $typeBadgeTheme = $theme['badge'];
                        $iconTheme = $theme['icon'];
                    @endphp
                    <article class="relative pl-12 md:pl-0">
                        <div class="absolute left-2 top-2 h-4 w-4 rounded-full border-4 border-white shadow md:left-1/2 md:-ml-2 {{ $theme['dot'] }}"></div>
                        <div class="{{ $isLeft ? 'md:mr-[52%]' : 'md:ml-[52%]' }}">
                            <div class="relative overflow-hidden rounded-3xl border p-6 shadow-[0_12px_35px_rgba(15,23,42,0.08)] backdrop-blur-xl {{ $cardTheme }}">
                                <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/70 blur-2xl"></div>
                                <div class="pointer-events-none absolute -bottom-10 -left-8 h-24 w-24 rounded-full bg-white/60 blur-2xl"></div>

                                <div class="relative z-10 flex items-center gap-2">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl {{ $iconTheme }}">
                                        @if($isExperience)
                                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                                <path d="M9 4V2h6v2h4a2 2 0 0 1 2 2v3H3V6a2 2 0 0 1 2-2h4Zm12 7v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7h18Zm-7 2h-4v2h4v-2Z"/>
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                                <path d="m12 3 10 5-10 5L2 8l10-5Zm-7.5 8.5L12 15l7.5-3.5V16L12 20l-7.5-4v-4.5Z"/>
                                            </svg>
                                        @endif
                                    </span>
                                    <p class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.12em] {{ $typeBadgeTheme }}">
                                        {{ $isExperience ? 'Work Experience' : 'Education' }}
                                    </p>
                                </div>
                                <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $item['title'] }}</h2>
                                <p class="mt-1 text-slate-700">{{ $item['subtitle'] }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $period }}</p>
                                @if($item['location'])
                                    <p class="mt-1 text-sm text-slate-500">{{ $item['location'] }}</p>
                                @endif
                                @if($item['description'])
                                    @php
                                        $description = $item['description'];
                                        $hasHtml = str_contains($description, '<');
                                        $plainDescription = trim(preg_replace('/\s+/u', ' ', strip_tags($description)));
                                        $lineBreakCount = substr_count(strip_tags($description), "\n");
                                        $hasListItems = str_contains($description, '<li>');
                                        $isLongDescription = \Illuminate\Support\Str::length($plainDescription) > 80 || $lineBreakCount >= 2 || $hasListItems;
                                    @endphp
                                    <div @if($isLongDescription) x-data="{ open: false }" @endif class="mt-4">
                                        <div
                                            class="text-sm leading-6 text-slate-600
                                            break-words [overflow-wrap:anywhere]
                                            [&_p]:my-1 [&_p:first-child]:mt-0 [&_p:last-child]:mb-0
                                            [&_strong]:font-semibold [&_em]:italic
                                            [&_ol]:my-3 [&_ol]:list-decimal [&_ol]:space-y-1 [&_ol]:pl-6
                                            [&_ul]:my-3 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-6
                                            [&_li]:pl-1 [&_li]:break-words [&_li]:[overflow-wrap:anywhere]
                                            [&_p]:break-words [&_p]:[overflow-wrap:anywhere]
                                            [&_a]:font-medium [&_a]:text-sky-600 [&_a]:underline"
                                            @if($isLongDescription) :class="open ? '' : '[display:-webkit-box] [overflow:hidden] [-webkit-line-clamp:2] [-webkit-box-orient:vertical]'" @endif
                                        >
                                            {!! $hasHtml ? $description : nl2br(e($description)) !!}
                                        </div>
                                        @if($isLongDescription)
                                            <button
                                                type="button"
                                                @click="open = !open"
                                                class="mt-2 text-sm font-medium text-sky-600 transition hover:text-sky-700"
                                                x-text="open ? 'See less' : 'See more'"
                                            ></button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-slate-500">Timeline entries will appear here after you add them from admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
