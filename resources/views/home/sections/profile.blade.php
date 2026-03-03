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
                        <x-home.profile-info-item
                            label="Name"
                            :value="$profile->name ?? '-'"
                            iconClass="bg-sky-100 text-sky-600"
                            valueClass="break-words [overflow-wrap:anywhere]"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z" />
                            </svg>
                        </x-home.profile-info-item>

                        <x-home.profile-info-item
                            label="Date of Birth"
                            :value="optional($profile?->date_of_birth)->format('d-M-Y') ?? '-'"
                            iconClass="bg-indigo-100 text-indigo-600"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                <path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2Zm14 8H3v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2Zm-9 3h4v4h-4Z" />
                            </svg>
                        </x-home.profile-info-item>

                        <x-home.profile-info-item
                            label="Marital Status"
                            :value="$profile?->marital_status ?? '-'"
                            iconClass="bg-rose-100 text-rose-600"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                <path d="M12 21s-6.7-4.35-9.33-8.15A5.5 5.5 0 0 1 12 6.2a5.5 5.5 0 0 1 9.33 6.65C18.7 16.65 12 21 12 21Z" />
                            </svg>
                        </x-home.profile-info-item>

                        <x-home.profile-info-item
                            label="Gender"
                            :value="$profile?->gender ?? '-'"
                            iconClass="bg-violet-100 text-violet-600"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                <path d="M12 2a7 7 0 0 1 4 12.74V22h-2v-4h-4v4H8v-7.26A7 7 0 0 1 12 2Zm0 2a5 5 0 1 0 5 5 5 5 0 0 0-5-5Z" />
                            </svg>
                        </x-home.profile-info-item>

                        <x-home.profile-info-item
                            label="Place of Birth"
                            :value="$profile?->place_of_birth ?? '-'"
                            iconClass="bg-emerald-100 text-emerald-600"
                            valueClass="break-words [overflow-wrap:anywhere]"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                <path d="M12 2a8 8 0 0 0-8 8c0 5.52 8 12 8 12s8-6.48 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 3-3 3 3 0 0 1-3 3Z" />
                            </svg>
                        </x-home.profile-info-item>

                        <x-home.profile-info-item
                            label="Current Address"
                            :value="$profile?->current_address ?? '-'"
                            iconClass="bg-amber-100 text-amber-600"
                            valueClass="break-words [overflow-wrap:anywhere]"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-current">
                                <path d="M12 3 3 9v12h18V9Zm-1 15H7v-4h4Zm6 0h-4v-7H7v7H5v-8.5L12 5l7 4.5Z" />
                            </svg>
                        </x-home.profile-info-item>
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

