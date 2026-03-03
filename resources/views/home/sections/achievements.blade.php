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
                <h2 class="mt-3 text-4xl font-extrabold tracking-tight">Achievement</h2>
                <p class="mt-4 max-w-2xl text-slate-200">Highlighted project outcomes, delivery impact, and measurable
                    results.</p>

                @if($featuredAchievement)
                <div class="mt-8 grid gap-5 lg:grid-cols-5">
                    <x-home.pulse-box
                        tag="article"
                        class="relative overflow-hidden rounded-3xl border border-white/20 bg-white/10 p-6 backdrop-blur-xl lg:col-span-3">
                        <div
                            class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-cyan-300/20 blur-2xl">
                        </div>
                        <p class="text-xs uppercase tracking-[0.18em] text-cyan-100/80">Featured Achievement</p>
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
                    </x-home.pulse-box>

                    <div class="grid gap-4 lg:col-span-2">
                        @forelse($otherAchievements as $achievement)
                        <x-home.pulse-box
                            tag="article"
                            class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-lg">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-cyan-100/80">Achievement</p>
                            <h4 class="mt-1 text-base font-semibold leading-snug">{{ $achievement->title }}</h4>
                            @if($achievement->achieved_at)
                            <p class="mt-1 text-xs text-slate-200/90">
                                {{ optional($achievement->achieved_at)->format('M Y') }}</p>
                            @endif
                            @if($achievement->project_url)
                            <a href="{{ $achievement->project_url }}" target="_blank" rel="noopener"
                                class="mt-2 inline-block text-xs font-semibold text-cyan-200 hover:text-cyan-100">Open</a>
                            @endif
                        </x-home.pulse-box>
                        @empty
                        <article
                            class="rounded-2xl border border-dashed border-white/30 bg-white/5 p-4 text-sm text-slate-200/80">
                            Add more achievements from admin to fill this showcase.
                        </article>
                        @endforelse
                    </div>
                </div>
                @else
                <x-home.empty-state message="Achievement entries will appear here after you add them from admin panel." />
                @endif
            </div>
        </div>
    </section>

