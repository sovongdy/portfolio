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
                            Achivement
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
                            <a href="{{ request()->routeIs('home') ? '#achievement' : route('home') . '#achievement' }}" data-nav-target="achievement" @click="mobileOpen = false" class="js-nav-tab rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/90">Achivement</a>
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
                <div class="flex w-full flex-nowrap items-center justify-start gap-2 overflow-x-auto whitespace-nowrap px-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:justify-center md:gap-3">
                    @foreach(($profile?->socialLinks ?? []) as $link)
                        @php
                            $platform = strtolower(trim($link->platform ?? ''));
                            $isGithub = str_contains($platform, 'github');
                            $isLinkedin = str_contains($platform, 'linkedin');
                            $isTelegram = str_contains($platform, 'telegram') || $platform === 'tg';
                            $isFacebook = str_contains($platform, 'facebook') || $platform === 'fb';
                            $isInstagram = str_contains($platform, 'instagram') || str_contains($platform, 'intragram') || $platform === 'ig';
                            $isThreads = str_contains($platform, 'threads') || str_contains($platform, 'threate') || str_contains($platform, 'thread');
                            $isX = $platform === 'x' || str_contains($platform, 'twitter') || str_contains($platform, 'x.com');
                            $isWhatsapp = str_contains($platform, 'whatsapp') || str_contains($platform, 'wa');
                            $isTiktok = str_contains($platform, 'tiktok') || str_contains($platform, 'tik tok');
                            $isYoutube = str_contains($platform, 'youtube') || str_contains($platform, 'yt');

                            $iconBadgeClass = match (true) {
                                $isFacebook => 'bg-[#1877F2]',
                                $isInstagram => 'bg-gradient-to-br from-[#F58529] via-[#DD2A7B] to-[#8134AF]',
                                $isLinkedin => 'bg-[#0A66C2]',
                                $isThreads => 'bg-black',
                                $isX => 'bg-black',
                                $isTelegram => 'bg-[#229ED9]',
                                $isWhatsapp => 'bg-[#25D366]',
                                $isTiktok => 'bg-black',
                                $isYoutube => 'bg-[#FF0000]',
                                $isGithub => 'bg-[#24292F]',
                                default => 'bg-slate-600',
                            };
                        @endphp
                        <a
                            href="{{ $link->url }}"
                            target="_blank"
                            rel="noopener"
                            aria-label="{{ $link->platform }}"
                            title="{{ $link->platform }}"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full transition hover:-translate-y-0.5 md:h-12 md:w-12"
                        >
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full shadow-sm md:h-9 md:w-9 {{ $iconBadgeClass }}">
                            @if($isGithub)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M12 2a10 10 0 0 0-3.162 19.487c.5.093.683-.212.683-.475 0-.237-.009-.865-.013-1.697-2.782.6-3.369-1.323-3.369-1.323-.455-1.145-1.11-1.45-1.11-1.45-.909-.61.07-.598.07-.598 1.004.07 1.532 1.017 1.532 1.017.892 1.514 2.341 1.077 2.91.824.092-.637.35-1.077.637-1.325-2.221-.249-4.556-1.094-4.556-4.87 0-1.075.39-1.954 1.03-2.643-.104-.249-.447-1.252.098-2.61 0 0 .84-.264 2.75 1.01a9.62 9.62 0 0 1 5 0c1.91-1.274 2.75-1.01 2.75-1.01.545 1.358.202 2.361.098 2.61.64.689 1.03 1.568 1.03 2.643 0 3.786-2.34 4.618-4.57 4.863.36.307.68.91.68 1.835 0 1.325-.013 2.393-.013 2.718 0 .264.182.572.69.474A10 10 0 0 0 12 2Z"/>
                                </svg>
                            @elseif($isLinkedin)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M4.98 3.5C4.98 4.88 3.87 6 2.49 6A2.5 2.5 0 1 1 4.98 3.5ZM.5 8h4v13h-4V8Zm7 0h3.82v1.78h.05c.53-1 1.84-2.06 3.78-2.06 4.04 0 4.79 2.58 4.79 5.93V21h-4v-6.39c0-1.52-.03-3.47-2.17-3.47-2.18 0-2.51 1.66-2.51 3.36V21h-4V8Z"/>
                                </svg>
                            @elseif($isTelegram)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M9.04 15.47 8.66 20.8c.55 0 .79-.24 1.08-.53l2.59-2.42 5.37 3.85c.98.53 1.67.25 1.93-.88l3.49-16.03h.01c.31-1.42-.53-1.98-1.49-1.63L1.25 10.8c-1.39.53-1.37 1.28-.24 1.62l5.2 1.58L18.3 6.64c.57-.36 1.09-.16.66.2"/>
                                </svg>
                            @elseif($isFacebook)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.5-3.88 3.78-3.88 1.1 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12Z"/>
                                </svg>
                            @elseif($isInstagram)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm8.5 1.75h-8.5A4 4 0 0 0 3.75 7.75v8.5a4 4 0 0 0 4 4h8.5a4 4 0 0 0 4-4v-8.5a4 4 0 0 0-4-4Zm-4.25 3.5a4.75 4.75 0 1 1 0 9.5 4.75 4.75 0 0 1 0-9.5Zm0 1.75a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.25-2a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5Z"/>
                                </svg>
                            @elseif($isThreads)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M14.98 10.72c-.22-1.34-1.16-2.2-2.73-2.45-2.24-.35-4.3.64-5.15 2.46-.66 1.43-.6 3.33.17 4.81.76 1.46 2.16 2.47 3.9 2.8 2.2.42 4.6-.3 5.83-1.76.8-.94 1.06-2.1.76-3.34-.2-.84-.62-1.55-1.23-2.05.08-.25.12-.51.12-.77 0-2.87-2.2-4.99-5.22-4.99-2.92 0-5.24 2.15-5.24 5.1 0 2.9 2.24 5.1 5.21 5.1 1.62 0 2.7-.63 3.21-1.86.2-.48.27-1.02.2-1.56-.66.03-1.38.18-2.06.45-.8.32-1.55.8-2.06 1.36-.7.76-.96 1.68-.73 2.58.25.96 1.02 1.67 2.12 1.95 1.3.32 2.56.03 3.46-.8.85-.8 1.24-1.98 1.08-3.3-.12-.99-.52-1.86-1.14-2.52Zm-2.25 7.1c-.66.58-1.58.78-2.54.54-.47-.12-.77-.38-.85-.69-.08-.32.04-.72.34-1.05.34-.38.88-.73 1.47-.97.48-.2.98-.31 1.44-.35.04.87-.21 1.57-.86 2.14Z"/>
                                </svg>
                            @elseif($isX)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M18.9 2H22l-6.78 7.76L23.2 22h-6.26l-4.9-6.75L6.12 22H3l7.25-8.3L.8 2h6.35l4.43 6.1L18.9 2Zm-1.1 18.1h1.73L6.2 3.82H4.38L17.8 20.1Z"/>
                                </svg>
                            @elseif($isWhatsapp)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M20.52 3.48A11.84 11.84 0 0 0 12.05 0C5.56 0 .29 5.27.29 11.76c0 2.07.54 4.09 1.56 5.86L0 24l6.57-1.72a11.72 11.72 0 0 0 5.48 1.4h.01c6.48 0 11.76-5.27 11.76-11.76 0-3.14-1.22-6.09-3.3-8.44ZM12.06 21.7h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.22-3.9 1.03 1.04-3.8-.24-.39a9.78 9.78 0 0 1-1.5-5.19c0-5.4 4.4-9.8 9.8-9.8 2.62 0 5.08 1.02 6.93 2.88a9.73 9.73 0 0 1 2.87 6.92c0 5.4-4.4 9.8-9.79 9.8Zm5.37-7.35c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.69.15-.2.3-.78.98-.95 1.18-.17.2-.35.23-.64.08-.3-.15-1.25-.46-2.37-1.46-.87-.78-1.46-1.74-1.63-2.03-.17-.3-.02-.46.13-.6.14-.14.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.69-1.66-.95-2.28-.25-.6-.5-.5-.69-.51h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.03-1.05 2.5 0 1.48 1.08 2.9 1.23 3.1.15.2 2.12 3.23 5.14 4.53.72.31 1.28.5 1.72.64.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z"/>
                                </svg>
                            @elseif($isTiktok)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M14.5 2h2.73a4.68 4.68 0 0 0 3.27 3.27V8a7.45 7.45 0 0 1-3.27-.76v6.1A6.34 6.34 0 1 1 10.9 7v2.83a3.51 3.51 0 1 0 2.77 3.43V2h.83Z"/>
                                </svg>
                            @elseif($isYoutube)
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M23 12s0-3.1-.4-4.6a2.9 2.9 0 0 0-2.1-2.1C19 5 12 5 12 5s-7 0-8.5.4a2.9 2.9 0 0 0-2.1 2.1C1 8.9 1 12 1 12s0 3.1.4 4.6a2.9 2.9 0 0 0 2.1 2.1C5 19 12 19 12 19s7 0 8.5-.4a2.9 2.9 0 0 0 2.1-2.1c.4-1.5.4-4.6.4-4.6ZM10 15.5V8.5l6 3.5-6 3.5Z"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current text-white" aria-hidden="true">
                                    <path d="M3 12a9 9 0 1 1 18 0 9 9 0 0 1-18 0Zm9-5a1 1 0 0 0-1 1v4.586l-1.293-1.293a1 1 0 1 0-1.414 1.414l3 3a1 1 0 0 0 1.414 0l3-3a1 1 0 0 0-1.414-1.414L13 12.586V8a1 1 0 0 0-1-1Z"/>
                                </svg>
                            @endif
                            </span>
                        </a>
                    @endforeach
                    @if(empty(($profile?->socialLinks ?? [])))
                        <span>Update social links from admin profile.</span>
                    @endif
                </div>
            </div>
        </footer>
    </body>
</html>
