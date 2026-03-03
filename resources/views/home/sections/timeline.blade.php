<section id="resume" data-section="resume" class="scroll-mt-32 mt-20">
    <x-home.section-header
        title="Resume Timeline"
        subtitle="A chronological overview of my work experience and education."
    />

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
                        <x-home.pulse-box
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
                        </x-home.pulse-box>
                    </div>
                </article>
                @empty
            <x-home.empty-state message="Timeline entries will appear here after you add them from admin panel." />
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
                                @include('home.sections.partials.certificate-card', ['certificate' => $certificate, 'cardTheme' => $cardTheme])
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
                                @include('home.sections.partials.certificate-card', ['certificate' => $certificate, 'cardTheme' => $cardTheme])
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
            <x-home.empty-state message="Certificate entries will appear here after you add them from admin panel." />
            @endif
        </div>
    </section>

