@extends('layouts.public')

@section('title', ($profile->name ?? 'Profile') . ' | Home')
@section('meta_description', $profile->headline ?? 'Personal profile')

@section('content')
<div x-data="{ globalPulse: document.readyState !== 'complete' }"
    x-init="if (globalPulse) { window.addEventListener('load', () => { globalPulse = false }, { once: true }); setTimeout(() => { globalPulse = false }, 8000); }">
    <section id="home" data-section="home" class="scroll-mt-32 grid gap-10 md:grid-cols-12 md:items-stretch">
        <div class="md:col-span-6">
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Profile</p>
            <h1 class="mt-3 text-5xl font-extrabold tracking-tight text-slate-950">{{ $profile->name ?? 'Your Name' }}
            </h1>
            <p class="mt-4 text-xl text-slate-700">{{ $profile->headline ?? 'Your professional headline' }}</p>
            <div class="mt-4 flex flex-wrap gap-3 text-sm text-slate-600">
                @if($profile?->status)
                <span
                    class="rounded-full border border-emerald-200 bg-emerald-100/80 px-3 py-1 font-medium text-emerald-700">{{ $profile->status }}</span>
                @endif
                @if($profile?->location)
                <span class="rounded-full border border-slate-200 bg-white/70 px-3 py-1">{{ $profile->location }}</span>
                @endif
            </div>
            <p class="mt-8 max-w-2xl break-words leading-7 text-slate-700 [overflow-wrap:anywhere]">
                {{ $profile->bio ?? 'Add your bio from admin panel.' }}</p>
            <div
                class="relative mt-8 overflow-hidden rounded-[1.75rem] border border-sky-100/90 bg-gradient-to-br from-sky-50/95 via-white to-indigo-50/80 p-6 shadow-[0_16px_45px_rgba(15,23,42,0.12)] dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-indigo-950/45">
                <div
                    class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-cyan-200/45 blur-3xl dark:bg-cyan-500/15">
                </div>
                <div
                    class="pointer-events-none absolute -bottom-14 -left-8 h-28 w-28 rounded-full bg-indigo-200/45 blur-3xl dark:bg-indigo-500/15">
                </div>

                <div class="relative z-10">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-600 dark:text-slate-300">
                        Personal Information</h2>
                    <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <p
                                class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
                                <span
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-sky-100 text-sky-600">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                        <path
                                            d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z" />
                                    </svg>
                                </span>
                                Name
                            </p>
                            <p
                                class="mt-2 break-words font-medium text-slate-800 [overflow-wrap:anywhere] dark:text-slate-100">
                                {{ $profile->name ?? '-' }}</p>
                        </div>
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <p
                                class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
                                <span
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                        <path
                                            d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2Zm14 8H3v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2Zm-9 3h4v4h-4Z" />
                                    </svg>
                                </span>
                                Date of Birth
                            </p>
                            <p class="mt-2 font-medium text-slate-800 dark:text-slate-100">
                                {{ optional($profile?->date_of_birth)->format('d-M-Y') ?? '-' }}</p>
                        </div>
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <p
                                class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
                                <span
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-rose-100 text-rose-600">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                        <path
                                            d="M12 21s-6.7-4.35-9.33-8.15A5.5 5.5 0 0 1 12 6.2a5.5 5.5 0 0 1 9.33 6.65C18.7 16.65 12 21 12 21Z" />
                                    </svg>
                                </span>
                                Marital Status
                            </p>
                            <p class="mt-2 font-medium text-slate-800 dark:text-slate-100">
                                {{ $profile?->marital_status ?? '-' }}</p>
                        </div>
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <p
                                class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
                                <span
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                        <path
                                            d="M12 2a7 7 0 0 1 4 12.74V22h-2v-4h-4v4H8v-7.26A7 7 0 0 1 12 2Zm0 2a5 5 0 1 0 5 5 5 5 0 0 0-5-5Z" />
                                    </svg>
                                </span>
                                Gender
                            </p>
                            <p class="mt-2 font-medium text-slate-800 dark:text-slate-100">
                                {{ $profile?->gender ?? '-' }}</p>
                        </div>
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <p
                                class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
                                <span
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                        <path
                                            d="M12 2a8 8 0 0 0-8 8c0 5.52 8 12 8 12s8-6.48 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 3-3 3 3 0 0 1-3 3Z" />
                                    </svg>
                                </span>
                                Place of Birth
                            </p>
                            <p
                                class="mt-2 break-words font-medium text-slate-800 [overflow-wrap:anywhere] dark:text-slate-100">
                                {{ $profile?->place_of_birth ?? '-' }}</p>
                        </div>
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/80 bg-white/75 p-3 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <p
                                class="flex items-center gap-2 text-xs uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">
                                <span
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                        <path d="M12 3 3 9v12h18V9Zm-1 15H7v-4h4Zm6 0h-4v-7H7v7H5v-8.5L12 5l7 4.5Z" />
                                    </svg>
                                </span>
                                Current Address
                            </p>
                            <p
                                class="mt-2 break-words font-medium text-slate-800 [overflow-wrap:anywhere] dark:text-slate-100">
                                {{ $profile?->current_address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="md:col-span-6 md:self-stretch">
            <div :class="globalPulse ? 'animate-pulse' : ''"
                class="flex flex-col rounded-3xl border border-white/80 bg-white/70 p-5 shadow-[0_10px_35px_rgba(15,23,42,0.1)] backdrop-blur-xl md:h-full">
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">My Photo</p>
                @php
                $photoUrls = collect(preg_split('/[\r\n,]+/', (string) ($profile?->photo_url ?? '')))
                ->map(fn ($url) => trim($url))
                ->filter()
                ->values();

                if ($photoUrls->isEmpty()) {
                $photoUrls = collect([asset('images/profile-placeholder.svg')]);
                }
                @endphp
                <div class="relative min-h-[300px] overflow-hidden rounded-xl border border-slate-200 bg-slate-100 sm:min-h-[360px] md:min-h-[420px] md:flex-1 lg:min-h-[520px]"
                    x-data="{
                        photos: @js($photoUrls->all()),
                        current: 0,
                        timer: null,
                        cols: 8,
                        rows: 6,
                        tiles: [],
                        overlayFrom: '',
                        checkerActive: false,
                        checkerReveal: false,
                        buildTiles() {
                            const items = [];
                            for (let r = 0; r < this.rows; r++) {
                                for (let c = 0; c < this.cols; c++) {
                                    const delay = ((r + c) % 2) * 140 + ((r * this.cols + c) * 18);
                                    const posX = this.cols > 1 ? (c / (this.cols - 1)) * 100 : 0;
                                    const posY = this.rows > 1 ? (r / (this.rows - 1)) * 100 : 0;
                                    items.push({ r, c, delay, posX, posY });
                                }
                            }
                            this.tiles = items;
                        },
                        tileStyle(tile) {
                            return `
                                left: ${(tile.c / this.cols) * 100}%;
                                top: ${(tile.r / this.rows) * 100}%;
                                width: ${100 / this.cols}%;
                                height: ${100 / this.rows}%;
                                background-image: url('${this.overlayFrom}');
                                background-size: ${this.cols * 100}% ${this.rows * 100}%;
                                background-position: ${tile.posX}% ${tile.posY}%;
                                opacity: ${this.checkerReveal ? 0 : 1};
                                transition-delay: ${tile.delay}ms;
                            `;
                        },
                        nextSlide() {
                            if (this.photos.length <= 1 || this.checkerActive) return;
                            this.overlayFrom = this.photos[this.current];
                            this.checkerActive = true;
                            this.checkerReveal = false;
                            this.current = (this.current + 1) % this.photos.length;
                            setTimeout(() => {
                                this.checkerReveal = false;
                                requestAnimationFrame(() => {
                                    this.checkerReveal = true;
                                });
                            }, 20);
                            setTimeout(() => {
                                this.checkerActive = false;
                            }, 1700);
                        },
                        start() {
                            if (this.photos.length <= 1) return;
                            this.timer = setInterval(() => {
                                this.nextSlide();
                            }, 10000);
                        },
                        init() {
                            this.buildTiles();
                            this.start();
                        }
                    }">
                    <img :src="photos[current]" alt="{{ ($profile->name ?? 'Profile') . ' photo' }}"
                        class="absolute inset-0 h-full w-full object-contain md:object-cover md:object-center">

                    <div x-show="checkerActive" class="absolute inset-0 pointer-events-none">
                        <template x-for="(tile, index) in tiles" :key="index">
                            <div class="absolute transition-opacity duration-700 ease-out" :style="tileStyle(tile)">
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="resume" data-section="resume" class="scroll-mt-32 mt-20">
        <div class="mx-auto max-w-3xl rounded-3xl p-8 text-center backdrop-blur-xl">
            <h2 class="text-4xl font-extrabold tracking-tight">Resume Timeline</h2>
            <p class="mt-4 text-lg text-slate-700">
                A chronological overview of my work experience and education.
            </p>
        </div>

        <div class="relative mx-auto mt-10 max-w-5xl">
            <div class="space-y-8">
                @php
                $timelineThemes = [
                [
                'card' => 'border-sky-100/90 bg-gradient-to-br from-sky-50/95 via-white to-cyan-50/75
                dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-sky-950/40',
                'badge' => 'border-sky-200 bg-sky-100/80 text-sky-700 dark:border-sky-900/60 dark:bg-sky-950/50
                dark:text-sky-300',
                'icon' => 'bg-sky-500/10 text-sky-600 dark:bg-sky-500/20 dark:text-sky-300',
                'dot' => 'bg-sky-500',
                ],
                [
                'card' => 'border-indigo-100/90 bg-gradient-to-br from-indigo-50/90 via-white to-violet-50/70
                dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900
                dark:to-indigo-950/45',
                'badge' => 'border-indigo-200 bg-indigo-100/80 text-indigo-700 dark:border-indigo-900/60
                dark:bg-indigo-950/50 dark:text-indigo-300',
                'icon' => 'bg-indigo-500/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-300',
                'dot' => 'bg-indigo-500',
                ],
                [
                'card' => 'border-emerald-100/90 bg-gradient-to-br from-emerald-50/95 via-white to-teal-50/75
                dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900
                dark:to-emerald-950/45',
                'badge' => 'border-emerald-200 bg-emerald-100/80 text-emerald-700 dark:border-emerald-900/60
                dark:bg-emerald-950/50 dark:text-emerald-300',
                'icon' => 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300',
                'dot' => 'bg-emerald-500',
                ],
                [
                'card' => 'border-amber-100/90 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/70
                dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900
                dark:to-amber-950/45',
                'badge' => 'border-amber-200 bg-amber-100/80 text-amber-700 dark:border-amber-900/60
                dark:bg-amber-950/50 dark:text-amber-300',
                'icon' => 'bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-300',
                'dot' => 'bg-amber-500',
                ],
                [
                'card' => 'border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-pink-50/70
                dark:border-slate-700 dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900
                dark:to-rose-950/45',
                'badge' => 'border-rose-200 bg-rose-100/80 text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/50
                dark:text-rose-300',
                'icon' => 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/20 dark:text-rose-300',
                'dot' => 'bg-rose-500',
                ],
                ];
                @endphp
                @forelse($timeline as $index => $item)
                @php
                $isLeft = $index % 2 === 0;
                $isExperience = $item['type'] === 'experience';
                $seed = ($item['type'] ?? '') . '|' . ($item['title'] ?? '') . '|' . ($item['subtitle'] ?? '') . '|' .
                $index;
                $themeIndex = intval(sprintf('%u', crc32($seed))) % count($timelineThemes);
                $theme = $timelineThemes[$themeIndex];
                $period = optional($item['start_date'])->format('M Y') . ' - ' .
                ($item['is_current'] ? 'Present' : optional($item['end_date'])->format('M Y'));
                $cardTheme = $theme['card'];
                $typeBadgeTheme = $theme['badge'];
                $iconTheme = $theme['icon'];
                @endphp
                <article class="relative pl-12 md:pl-0">
                    <div
                        class="absolute left-2 top-2 h-4 w-4 rounded-full border-4 border-white shadow md:left-1/2 md:-ml-2 {{ $theme['dot'] }}">
                    </div>
                    <div class="{{ $isLeft ? 'md:mr-[52%]' : 'md:ml-[52%]' }}">
                        <div :class="globalPulse ? 'animate-pulse' : ''"
                            class="relative overflow-hidden rounded-3xl border p-6 shadow-[0_12px_35px_rgba(15,23,42,0.08)] backdrop-blur-xl {{ $cardTheme }}">
                            <div
                                class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/70 blur-2xl">
                            </div>
                            <div
                                class="pointer-events-none absolute -bottom-10 -left-8 h-24 w-24 rounded-full bg-white/60 blur-2xl">
                            </div>

                            <div class="relative z-10 flex items-center gap-2">
                                <span
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-xl {{ $iconTheme }}">
                                    @if($isExperience)
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                        <path
                                            d="M9 4V2h6v2h4a2 2 0 0 1 2 2v3H3V6a2 2 0 0 1 2-2h4Zm12 7v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7h18Zm-7 2h-4v2h4v-2Z" />
                                    </svg>
                                    @else
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                        <path
                                            d="m12 3 10 5-10 5L2 8l10-5Zm-7.5 8.5L12 15l7.5-3.5V16L12 20l-7.5-4v-4.5Z" />
                                    </svg>
                                    @endif
                                </span>
                                <p
                                    class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.12em] {{ $typeBadgeTheme }}">
                                    {{ $isExperience ? 'Work Experience' : 'Education' }}
                                </p>
                            </div>
                            <h3 class="mt-2 text-xl font-semibold tracking-tight">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-slate-700">{{ $item['subtitle'] }} |
                                @if($item['location']){{ $item['location'] }}@endif</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $period }}</p>
                            @if($item['description'])
                            @php
                            $description = $item['description'];
                            $hasHtml = str_contains($description, '<');
                                $plainDescription=trim(preg_replace('/\s+/u', ' ' , strip_tags($description)));
                                $lineBreakCount=substr_count(strip_tags($description), "\n" );
                                $hasListItems=str_contains($description, '<li>' );
                                $isLongDescription=\Illuminate\Support\Str::length($plainDescription)> 80 ||
                                $lineBreakCount >= 2 || $hasListItems;
                                @endphp
                                <div @if($isLongDescription) x-data="{ open: false }" @endif class="mt-4">
                                    <div class="text-sm leading-6 text-slate-600
                                            break-words [overflow-wrap:anywhere]
                                            [&_p]:my-1 [&_p:first-child]:mt-0 [&_p:last-child]:mb-0
                                            [&_strong]:font-semibold [&_em]:italic
                                            [&_ol]:my-3 [&_ol]:list-decimal [&_ol]:space-y-1 [&_ol]:pl-6
                                            [&_ul]:my-3 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-6
                                            [&_li]:pl-1 [&_li]:break-words [&_li]:[overflow-wrap:anywhere]
                                            [&_p]:break-words [&_p]:[overflow-wrap:anywhere]
                                            [&_a]:font-medium [&_a]:text-sky-600 [&_a]:underline"
                                        @if($isLongDescription)
                                        :class="open ? '' : '[display:-webkit-box] [overflow:hidden] [-webkit-line-clamp:2] [-webkit-box-orient:vertical]'"
                                        @endif>
                                        {!! $hasHtml ? $description : nl2br(e($description)) !!}
                                    </div>
                                    @if($isLongDescription)
                                    <button type="button" @click="open = !open"
                                        class="mt-2 text-sm font-medium text-sky-600 transition hover:text-sky-700"
                                        x-text="open ? 'See less' : 'See more'"></button>
                                    @endif
                                </div>
                                @endif
                        </div>
                    </div>
                </article>
                @empty
                <p :class="globalPulse ? 'animate-pulse' : ''"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white/70 p-4 text-sm text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-400">
                    Timeline entries will appear here after you add them from admin panel.
                </p>
                @endforelse
            </div>
        </div>

        <div class="mx-auto mt-12 max-w-5xl">
            <div class="mb-7 text-center">
                <h3 class="mt-2 text-3xl font-bold tracking-tight">Certificates</h3>
                <p class="mt-2 text-slate-600 dark:text-slate-300">Professional certifications and validated learning
                    milestones.</p>
            </div>

            @php
            $certificateThemes = [
            'border-cyan-100/90 bg-gradient-to-br from-cyan-50/95 via-white to-sky-50/80 dark:border-slate-700
            dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-cyan-950/40',
            'border-indigo-100/90 bg-gradient-to-br from-indigo-50/90 via-white to-violet-50/75 dark:border-slate-700
            dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-indigo-950/40',
            'border-emerald-100/90 bg-gradient-to-br from-emerald-50/95 via-white to-teal-50/80 dark:border-slate-700
            dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-emerald-950/40',
            'border-amber-100/90 bg-gradient-to-br from-amber-50/95 via-white to-orange-50/80 dark:border-slate-700
            dark:bg-gradient-to-br dark:from-slate-900 dark:via-slate-900 dark:to-amber-950/40',
            ];
            @endphp

            @php
            $certificateSlides = $certificates->values()->chunk(2);
            @endphp

            @if($certificateSlides->isNotEmpty())
            <div x-data="{
                        active: 0,
                        total: {{ $certificateSlides->count() }},
                        timer: null,
                        isResetting: false,
                        modalOpen: false,
                        modalUrl: '',
                        modalTitle: '',
                        start() {
                            this.stop();
                            if (this.total <= 1) return;
                            this.timer = setInterval(() => this.next(), 6000);
                        },
                        stop() {
                            if (this.timer) {
                                clearInterval(this.timer);
                                this.timer = null;
                            }
                        },
                        next() {
                            if (this.total <= 1) return;
                            this.active += 1;
                        },
                        activeIndex() {
                            return this.total ? this.active % this.total : 0;
                        },
                        goTo(target) {
                            if (this.total <= 1) return;
                            const current = this.activeIndex();
                            const steps = (target - current + this.total) % this.total;
                            if (steps === 0) return;
                            this.active += steps;
                        },
                        onTransitionEnd(event) {
                            if (event.target !== this.$refs.track) return;
                            if (this.total <= 1 || this.active < this.total) return;

                            this.isResetting = true;
                            this.active = this.active % this.total;
                            this.$nextTick(() => {
                                requestAnimationFrame(() => {
                                    this.isResetting = false;
                                });
                            });
                        },
                        openModal(url, title) {
                            this.modalUrl = url || '';
                            this.modalTitle = title || 'Certificate';
                            this.modalOpen = true;
                        },
                        closeModal() {
                            this.modalOpen = false;
                        }
                    }" x-init="start()" @mouseenter="stop()" @mouseleave="start()"
                @keydown.escape.window="closeModal()" class="relative">
                <div class="overflow-hidden py-4">
                    <div x-ref="track" @transitionend="onTransitionEnd($event)"
                        class="flex transform-gpu will-change-transform ease-in-out"
                        :class="isResetting ? 'transition-none' : 'transition-transform duration-700'"
                        :style="`transform: translateX(-${active * 100}%);`">
                        @foreach($certificateSlides as $slide)
                        <div class="w-full shrink-0">
                            <div class="grid gap-5 md:grid-cols-2">
                                @foreach($slide as $certificate)
                                @php
                                $seed = ($certificate->id ?? '') . '|' . ($certificate->title ?? '');
                                $themeIndex = intval(sprintf('%u', crc32($seed))) % count($certificateThemes);
                                $cardTheme = $certificateThemes[$themeIndex];
                                @endphp
                                <article :class="globalPulse ? 'animate-pulse' : ''"
                                    class="group relative overflow-hidden rounded-3xl border p-6 backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 {{ $cardTheme }}">
                                    <div
                                        class="pointer-events-none absolute -right-10 -top-10 h-24 w-24 rounded-full bg-white/75 blur-2xl">
                                    </div>
                                    <div
                                        class="pointer-events-none absolute -bottom-12 -left-10 h-24 w-24 rounded-full bg-white/70 blur-2xl">
                                    </div>

                                    <div class="relative z-10">
                                        <div class="flex items-start justify-between gap-3">
                                            <span
                                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-cyan-200/80 bg-white/80 text-cyan-600 dark:border-cyan-900/60 dark:bg-slate-800/70 dark:text-cyan-300">
                                                <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current"
                                                    aria-hidden="true">
                                                    <path
                                                        d="M12 2 2 7v6c0 5.55 3.84 10.74 10 12 6.16-1.26 10-6.45 10-12V7L12 2Zm0 2.18 7.5 3.75v5.07c0 4.5-3.01 8.74-7.5 9.9C7.51 21.74 4.5 17.5 4.5 13V7.93L12 4.18Zm-1 5.32v5l4 2 .75-1.23L12.5 13.5V9.5H11Z" />
                                                </svg>
                                            </span>
                                            <span
                                                class="rounded-full border border-emerald-200/80 bg-emerald-100/80 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                                                Verified
                                            </span>
                                        </div>

                                        <h4
                                            class="mt-4 text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                                            {{ $certificate->title }}</h4>
                                        <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">
                                            {{ $certificate->issuer ?: 'Unknown issuer' }}</p>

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
                                            <span
                                                class="font-semibold text-slate-600 dark:text-slate-300">{{ $certificate->credential_id }}</span>
                                        </p>
                                        @endif

                                        @if($certificate->description)
                                        <p
                                            class="mt-4 line-clamp-3 break-words text-sm leading-6 text-slate-600 [overflow-wrap:anywhere] dark:text-slate-300">
                                            {{ $certificate->description }}</p>
                                        @endif

                                        @if($certificate->certificate_image_url || $certificate->credential_url)
                                        <button type="button"
                                            data-url="{{ $certificate->certificate_image_url ?: $certificate->credential_url }}"
                                            data-title="{{ $certificate->title }}"
                                            @click.prevent="openModal($el.dataset.url, $el.dataset.title)"
                                            class="mt-5 inline-flex items-center gap-2 rounded-full border border-cyan-300/70 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-600 transition hover:bg-cyan-500/15 dark:border-cyan-800/70 dark:bg-cyan-950/40 dark:text-cyan-300">
                                            View Certificate
                                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                                <path
                                                    d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3ZM5 5h6v2H7v10h10v-4h2v6H5V5Z" />
                                            </svg>
                                        </button>
                                        @endif
                                    </div>
                                </article>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                        @if($certificateSlides->count() > 1)
                        <div class="w-full shrink-0">
                            <div class="grid gap-5 md:grid-cols-2">
                                @foreach($certificateSlides->first() as $certificate)
                                @php
                                $seed = ($certificate->id ?? '') . '|' . ($certificate->title ?? '');
                                $themeIndex = intval(sprintf('%u', crc32($seed))) % count($certificateThemes);
                                $cardTheme = $certificateThemes[$themeIndex];
                                @endphp
                                <article :class="globalPulse ? 'animate-pulse' : ''"
                                    class="group relative overflow-hidden rounded-3xl border p-6 backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 {{ $cardTheme }}">
                                    <div
                                        class="pointer-events-none absolute -right-10 -top-10 h-24 w-24 rounded-full bg-white/75 blur-2xl">
                                    </div>
                                    <div
                                        class="pointer-events-none absolute -bottom-12 -left-10 h-24 w-24 rounded-full bg-white/70 blur-2xl">
                                    </div>

                                    <div class="relative z-10">
                                        <div class="flex items-start justify-between gap-3">
                                            <span
                                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-cyan-200/80 bg-white/80 text-cyan-600 dark:border-cyan-900/60 dark:bg-slate-800/70 dark:text-cyan-300">
                                                <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current"
                                                    aria-hidden="true">
                                                    <path
                                                        d="M12 2 2 7v6c0 5.55 3.84 10.74 10 12 6.16-1.26 10-6.45 10-12V7L12 2Zm0 2.18 7.5 3.75v5.07c0 4.5-3.01 8.74-7.5 9.9C7.51 21.74 4.5 17.5 4.5 13V7.93L12 4.18Zm-1 5.32v5l4 2 .75-1.23L12.5 13.5V9.5H11Z" />
                                                </svg>
                                            </span>
                                            <span
                                                class="rounded-full border border-emerald-200/80 bg-emerald-100/80 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                                                Verified
                                            </span>
                                        </div>

                                        <h4
                                            class="mt-4 text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                                            {{ $certificate->title }}</h4>
                                        <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">
                                            {{ $certificate->issuer ?: 'Unknown issuer' }}</p>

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
                                            <span
                                                class="font-semibold text-slate-600 dark:text-slate-300">{{ $certificate->credential_id }}</span>
                                        </p>
                                        @endif

                                        @if($certificate->description)
                                        <p
                                            class="mt-4 line-clamp-3 break-words text-sm leading-6 text-slate-600 [overflow-wrap:anywhere] dark:text-slate-300">
                                            {{ $certificate->description }}</p>
                                        @endif

                                        @if($certificate->certificate_image_url || $certificate->credential_url)
                                        <button type="button"
                                            data-url="{{ $certificate->certificate_image_url ?: $certificate->credential_url }}"
                                            data-title="{{ $certificate->title }}"
                                            @click.prevent="openModal($el.dataset.url, $el.dataset.title)"
                                            class="mt-5 inline-flex items-center gap-2 rounded-full border border-cyan-300/70 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-600 transition hover:bg-cyan-500/15 dark:border-cyan-800/70 dark:bg-cyan-950/40 dark:text-cyan-300">
                                            View Certificate
                                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                                <path
                                                    d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3ZM5 5h6v2H7v10h10v-4h2v6H5V5Z" />
                                            </svg>
                                        </button>
                                        @endif
                                    </div>
                                </article>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                @if($certificateSlides->count() > 1)
                <div class="mt-4 flex items-center justify-center gap-2">
                    @foreach($certificateSlides as $slideIndex => $slide)
                    <button type="button" @click="goTo({{ $slideIndex }})"
                        class="m-0 inline-flex h-3 w-3 appearance-none items-center justify-center rounded-full bg-transparent p-0 align-middle leading-none outline-none ring-0 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400/60"
                        :class="activeIndex() === {{ $slideIndex }} ? 'w-8 border-2 border-cyan-500' : 'border border-cyan-500/70 opacity-80 dark:border-cyan-400/70'"
                        style="background: transparent !important;">
                        <span class="sr-only">Slide {{ $slideIndex + 1 }}</span>
                    </button>
                    @endforeach
                </div>
                @endif

                <div x-cloak x-show="modalOpen" x-transition.opacity
                    class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/75 p-4"
                    @click.self="closeModal()">
                    <div
                        class="w-full max-w-4xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                        <div
                            class="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-700">
                            <h4 class="truncate pr-4 text-sm font-semibold text-slate-900 dark:text-slate-100"
                                x-text="modalTitle"></h4>
                            <button type="button" @click="closeModal()"
                                class="rounded-lg border border-slate-300 px-2 py-1 text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800">X</button>
                        </div>
                        <div class="max-h-[75vh] overflow-auto bg-slate-100 p-3 dark:bg-slate-950">
                            <img :src="modalUrl" :alt="modalTitle"
                                class="mx-auto h-auto max-h-[70vh] w-full rounded-xl object-contain">
                        </div>
                    </div>
                </div>
            </div>
            @else
            <p :class="globalPulse ? 'animate-pulse' : ''"
                class="rounded-2xl border border-dashed border-slate-300 bg-white/70 p-4 text-sm text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-400">
                certificates entries will appear here after you add them from admin panel.
            </p>
            @endif
        </div>
    </section>

    <section id="achievement" data-section="achievement" class="scroll-mt-32 mt-20">
        @php
        $achievementItems = $achievements->take(6)->values();
        $featuredAchievement = $achievementItems->first();
        $otherAchievements = $achievementItems->slice(1);
        @endphp

        <div
            class="relative overflow-hidden rounded-[2rem] border border-slate-200/80 bg-gradient-to-br from-slate-900 via-slate-800 to-sky-900 p-8 text-white shadow-[0_22px_55px_rgba(15,23,42,0.25)]">
            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-300/20 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-indigo-300/20 blur-3xl">
            </div>

            <div class="relative z-10">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-cyan-200/90">Achievement Showcase</p>
                <h2 class="mt-3 text-4xl font-extrabold tracking-tight">Achivement</h2>
                <p class="mt-4 max-w-2xl text-slate-200">Highlighted project outcomes, delivery impact, and measurable
                    results.</p>

                @if($featuredAchievement)
                <div class="mt-8 grid gap-5 lg:grid-cols-5">
                    <article :class="globalPulse ? 'animate-pulse' : ''"
                        class="relative overflow-hidden rounded-3xl border border-white/20 bg-white/10 p-6 backdrop-blur-xl lg:col-span-3">
                        <div
                            class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-cyan-300/20 blur-2xl">
                        </div>
                        <p class="text-xs uppercase tracking-[0.18em] text-cyan-100/80">Featured Achivement</p>
                        <h3 class="mt-3 text-2xl font-bold tracking-tight">{{ $featuredAchievement->title }}</h3>
                        @if($featuredAchievement->achieved_at)
                        <p class="mt-2 text-sm text-slate-200/90">
                            {{ optional($featuredAchievement->achieved_at)->format('F Y') }}</p>
                        @endif
                        <p class="mt-4 text-sm leading-7 text-slate-100/90">
                            {{ $featuredAchievement->summary ?: 'Achievement details will appear here.' }}</p>
                        @if($featuredAchievement->project_url)
                        <a href="{{ $featuredAchievement->project_url }}" target="_blank" rel="noopener"
                            class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                            View Project
                            <span aria-hidden="true">-></span>
                        </a>
                        @endif
                    </article>

                    <div class="grid gap-4 lg:col-span-2">
                        @forelse($otherAchievements as $achievement)
                        <article :class="globalPulse ? 'animate-pulse' : ''"
                            class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-lg">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-cyan-100/80">Achivement</p>
                            <h4 class="mt-1 text-base font-semibold leading-snug">{{ $achievement->title }}</h4>
                            @if($achievement->achieved_at)
                            <p class="mt-1 text-xs text-slate-200/90">
                                {{ optional($achievement->achieved_at)->format('M Y') }}</p>
                            @endif
                            @if($achievement->project_url)
                            <a href="{{ $achievement->project_url }}" target="_blank" rel="noopener"
                                class="mt-2 inline-block text-xs font-semibold text-cyan-200 hover:text-cyan-100">Open</a>
                            @endif
                        </article>
                        @empty
                        <article
                            class="rounded-2xl border border-dashed border-white/30 bg-white/5 p-4 text-sm text-slate-200/80">
                            Add more achivements from admin to fill this showcase.
                        </article>
                        @endforelse
                    </div>
                </div>
                @else
                <p :class="globalPulse ? 'animate-pulse' : ''"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white/70 p-4 text-sm text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-400">
                    Achivements entries will appear here after you add them from admin panel.
                </p>
                @endif
            </div>
        </div>
    </section>

    <section id="blog" data-section="blog" class="scroll-mt-32 mt-20">
        <div class="mx-auto max-w-3xl rounded-3xl p-8 text-center backdrop-blur-xl">
            <h2 class="text-4xl font-extrabold tracking-tight">Blog</h2>
            <p class="mt-4 text-lg text-slate-700">Thoughts, notes, and lessons from my work.</p>
        </div>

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

        @forelse($posts as $post)
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            @php
            $seed = ($post->id ?? '') . '|' . ($post->title ?? '');
            $themeIndex = intval(sprintf('%u', crc32($seed))) % count($blogThemes);
            $blogCardTheme = $blogThemes[$themeIndex];
            @endphp
            <article :class="globalPulse ? 'animate-pulse' : ''"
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
            </article>
        </div>
        @empty
            <p :class="globalPulse ? 'animate-pulse' : ''"
                class="rounded-2xl border border-dashed border-slate-300 bg-white/70 p-4 text-sm text-center text-slate-500 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-400">
                Blog entries will appear here after you add them from admin panel.
            </p>
        @endforelse
    </section>
</div>
@endsection
