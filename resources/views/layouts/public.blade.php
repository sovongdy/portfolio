<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name'))</title>
        <meta name="description" content="@yield('meta_description', 'Personal profile and blog')">
        <script>
            (() => {
                const saved = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            [x-cloak] {
                display: none !important;
            }
            .dark [class*="bg-white/"] {
                background-color: rgb(15 23 42 / 0.72) !important;
            }
            .dark [class*="border-white/"] {
                border-color: rgb(71 85 105 / 0.55) !important;
            }
            .dark [class*="text-slate-9"],
            .dark [class*="text-slate-8"],
            .dark [class*="text-slate-7"] {
                color: rgb(226 232 240) !important;
            }
            .dark [class*="text-slate-6"],
            .dark [class*="text-slate-5"] {
                color: rgb(148 163 184) !important;
            }
        </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-b from-sky-100 via-slate-50 to-white text-slate-900 antialiased dark:from-slate-950 dark:via-slate-900 dark:to-slate-900 dark:text-slate-100" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui;">
        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute -left-16 top-10 h-56 w-56 rounded-full bg-cyan-300/40 blur-3xl dark:bg-cyan-500/15"></div>
            <div class="absolute right-8 top-20 h-72 w-72 rounded-full bg-blue-300/35 blur-3xl dark:bg-blue-600/15"></div>
            <div class="absolute bottom-16 left-1/2 h-64 w-64 -translate-x-1/2 rounded-full bg-indigo-200/30 blur-3xl dark:bg-indigo-500/15"></div>
        </div>

        <div class="min-h-screen px-6">
            <header class="fixed inset-x-0 top-4 z-50 flex justify-center px-6">
                <nav
                    x-data="{
                        mobileOpen: false,
                        isDark: document.documentElement.classList.contains('dark'),
                        toggleTheme() {
                            this.isDark = !this.isDark;
                            document.documentElement.classList.toggle('dark', this.isDark);
                            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                        }
                    }"
                    class="relative flex w-full max-w-6xl items-center justify-between rounded-2xl border border-white/70 bg-white/55 px-4 py-3 shadow-[0_10px_40px_rgba(15,23,42,0.12)] backdrop-blur-xl dark:border-slate-700/80 dark:bg-slate-900/70 dark:shadow-[0_10px_35px_rgba(2,6,23,0.6)] md:px-5"
                >
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <img
                            src="{{ $profile?->logo_url ?: asset('images/logo.png') }}"
                            alt="{{ ($profile->name ?? config('app.name')) . ' logo' }}"
                            class="h-10 w-auto rounded-2xl object-contain md:h-12"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                        >
                        <span
                            class="inline-flex h-12 items-center rounded-2xl border border-white/80 bg-white/80 px-4 text-base font-semibold tracking-tight text-slate-900 shadow-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 md:h-20 md:px-5 md:text-[32px]"
                            style="display:none;"
                        >
                            {{ $profile->name ?? config('app.name') }}
                        </span>
                    </a>

                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/70 bg-white/70 text-slate-700 shadow-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 md:hidden"
                        aria-label="Toggle menu"
                    >
                        <svg x-show="!mobileOpen" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="2" stroke-linecap="round">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                        <svg x-show="mobileOpen" x-cloak viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="2" stroke-linecap="round">
                            <path d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </button>

                    <div class="hidden items-center gap-4 text-sm font-medium md:flex lg:gap-6">
                        <a
                            href="{{ request()->routeIs('home') ? '#home' : route('home') . '#home' }}"
                            data-nav-target="home"
                            class="js-nav-tab rounded-full bg-white/80 px-4 py-2 text-cyan-500 !text-cyan-500 ring-1 ring-white/70 shadow-sm dark:bg-slate-800 dark:text-cyan-300 dark:!text-cyan-300 dark:ring-slate-700"
                        >
                            Home
                        </a>
                        <a
                            href="{{ request()->routeIs('home') ? '#resume' : route('home') . '#resume' }}"
                            data-nav-target="resume"
                            class="js-nav-tab rounded-full px-4 py-2 text-slate-600 hover:bg-white/60 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                        >
                            Resume
                        </a>
                        <a
                            href="{{ request()->routeIs('home') ? '#achievement' : route('home') . '#achievement' }}"
                            data-nav-target="achievement"
                            class="js-nav-tab rounded-full px-4 py-2 text-slate-600 hover:bg-white/60 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                        >
                            Achievement
                        </a>
                        <a
                            href="{{ request()->routeIs('home') ? '#blog' : route('home') . '#blog' }}"
                            data-nav-target="blog"
                            class="js-nav-tab rounded-full px-4 py-2 text-slate-600 hover:bg-white/60 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                        >
                            Blog
                        </a>
                        <button
                            type="button"
                            @click="toggleTheme()"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/80 bg-white/80 text-slate-600 transition hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-white"
                            aria-label="Toggle dark mode"
                            :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                        >
                            <svg x-show="!isDark" viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true">
                                <path d="M6.76 4.84 5.34 3.42 3.92 4.84l1.42 1.42 1.42-1.42Zm10.48 0 1.42-1.42 1.42 1.42-1.42 1.42-1.42-1.42ZM12 4V1h-1v3h1Zm0 19v-3h-1v3h1ZM4 13H1v-1h3v1Zm22 0h-3v-1h3v1ZM6.76 19.16l-1.42 1.42-1.42-1.42 1.42-1.42 1.42 1.42Zm13.9 1.42-1.42-1.42 1.42-1.42 1.42 1.42-1.42 1.42ZM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Z"/>
                            </svg>
                            <svg x-show="isDark" x-cloak viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true">
                                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 1 0 9.8 9.8Z"/>
                            </svg>
                        </button>
                        @auth
                            <a href="{{ route('admin') }}" class="{{ request()->routeIs('admin') ? 'rounded-full bg-white/80 px-4 py-2 text-cyan-500 ring-1 ring-white/70 shadow-sm dark:bg-slate-800 dark:text-cyan-300 dark:ring-slate-700' : 'rounded-full px-4 py-2 text-slate-600 hover:bg-white/60 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">Admin</a>
                        @else
                            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'rounded-full bg-white/80 px-4 py-2 text-cyan-500 ring-1 ring-white/70 shadow-sm dark:bg-slate-800 dark:text-cyan-300 dark:ring-slate-700' : 'rounded-full px-4 py-2 text-slate-600 hover:bg-white/60 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">Login</a>
                        @endauth
                    </div>

                    <div
                        x-show="mobileOpen"
                        x-cloak
                        @click.outside="mobileOpen = false"
                        class="absolute left-0 right-0 top-[calc(100%+0.5rem)] z-50 rounded-2xl border border-slate-200 bg-white p-3 shadow-[0_12px_35px_rgba(15,23,42,0.16)] dark:border-slate-700 dark:bg-slate-950 md:hidden"
                    >
                        <div class="flex flex-col gap-2 text-sm font-medium">
                            <button
                                type="button"
                                @click="toggleTheme()"
                                class="inline-flex items-center justify-center rounded-xl border border-white/70 bg-white/80 px-3 py-2 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                            >
                                <span x-text="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"></span>
                            </button>
                            <a href="{{ request()->routeIs('home') ? '#home' : route('home') . '#home' }}" data-nav-target="home" @click="mobileOpen = false" class="js-nav-tab rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Home</a>
                            <a href="{{ request()->routeIs('home') ? '#resume' : route('home') . '#resume' }}" data-nav-target="resume" @click="mobileOpen = false" class="js-nav-tab rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Resume</a>
                            <a href="{{ request()->routeIs('home') ? '#achievement' : route('home') . '#achievement' }}" data-nav-target="achievement" @click="mobileOpen = false" class="js-nav-tab rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Achievement</a>
                            <a href="{{ request()->routeIs('home') ? '#blog' : route('home') . '#blog' }}" data-nav-target="blog" @click="mobileOpen = false" class="js-nav-tab rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Blog</a>
                            @auth
                                <a href="{{ route('admin') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Admin</a>
                            @else
                                <a href="{{ route('login') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Login</a>
                            @endauth
                        </div>
                    </div>
                </nav>
            </header>

            <main class="mx-auto max-w-6xl pb-28 pt-32 md:pt-36">
                @yield('content')
            </main>
        </div>

        <footer class="fixed inset-x-0 bottom-2 z-40 flex justify-center px-6 md:bottom-4 md:px-4">
            <div class="flex w-full max-w-3xl items-center justify-center rounded-2xl border border-white/70 bg-white/65 px-3 py-2 shadow-[0_10px_40px_rgba(15,23,42,0.14)] backdrop-blur-xl dark:border-slate-700 dark:bg-slate-900/80 md:px-6 md:py-3">
                <div class="flex w-full flex-nowrap items-center justify-center gap-2 overflow-x-auto whitespace-nowrap px-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:gap-3">
                    @foreach(($profile?->socialLinks ?? []) as $link)
                        <x-home.social-icon :link="$link" />
                    @endforeach
                    @if(($profile?->socialLinks?->isEmpty() ?? true))
                        <span>Update social links from admin profile.</span>
                    @endif
                </div>
            </div>
        </footer>
    </body>
</html>
