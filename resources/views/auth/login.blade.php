<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Login | {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#eef1fb] text-slate-800 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-20 bottom-0 h-56 w-56 rounded-full bg-cyan-500/35 blur-3xl"></div>
            <div class="absolute right-0 top-10 h-56 w-56 rounded-full bg-blue-500/30 blur-3xl"></div>
            <div class="absolute left-1/2 top-0 h-20 w-64 -translate-x-1/2 rounded-b-3xl bg-cyan-500/70"></div>
        </div>

        <main class="relative mx-auto flex min-h-screen w-full max-w-6xl items-center px-4 py-8 sm:px-6">
            <section class="w-full rounded-[2rem] border border-white/90 bg-white/90 p-4 shadow-[0_20px_55px_rgba(15,23,42,0.2)] backdrop-blur-sm sm:p-6 lg:p-9">
                <div class="grid items-center gap-6 lg:grid-cols-2">
                    <div class="rounded-[1.5rem] bg-gradient-to-br from-cyan-50 to-blue-100 p-6">
                        <div class="mx-auto max-w-md">
                            <svg viewBox="0 0 480 280" class="h-auto w-full" aria-hidden="true">
                                <rect x="110" y="95" width="270" height="140" rx="18" fill="#3b82f6" opacity="0.95"/>
                                <path d="M160 95c0-45 36-81 80-81s80 36 80 81h-28c0-29-23-52-52-52s-52 23-52 52h-28Z" fill="#0f4fa8"/>
                                <circle cx="246" cy="162" r="18" fill="#0f4fa8"/>
                                <rect x="240" y="175" width="12" height="32" rx="6" fill="#0f4fa8"/>
                                <circle cx="120" cy="70" r="20" fill="#ef4444"/>
                                <rect x="135" y="62" width="130" height="16" rx="8" fill="#ef4444"/>
                                <circle cx="270" cy="70" r="7" fill="#ffffff"/>
                                <circle cx="84" cy="196" r="26" fill="#60a5fa"/>
                                <rect x="67" y="220" width="36" height="20" rx="10" fill="#2563eb"/>
                                <circle cx="392" cy="215" r="24" fill="#22d3ee"/>
                            </svg>
                            <p class="mt-4 text-center text-sm font-medium text-slate-600">Secure access to your admin panel</p>
                        </div>
                    </div>

                    <div class="mx-auto w-full max-w-md px-2 sm:px-4">
                        <h1 class="text-center text-3xl font-bold tracking-tight text-slate-900">User Login</h1>

                        <x-auth-session-status class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                            @csrf

                            <div>
                                <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Username</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    class="w-full rounded-full border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-800 outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-2 focus:ring-cyan-200"
                                    placeholder="Enter email"
                                >
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
                            </div>

                            <div>
                                <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    class="w-full rounded-full border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-800 outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-2 focus:ring-cyan-200"
                                    placeholder="Enter password"
                                >
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                                    <span>Remember</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-cyan-600 hover:text-cyan-700">
                                        Forgot Password?
                                    </a>
                                @endif
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-full bg-gradient-to-r from-cyan-500 to-blue-500 px-5 py-3 text-sm font-bold tracking-[0.15em] text-white shadow-[0_12px_30px_rgba(6,182,212,0.35)] transition hover:brightness-105"
                            >
                                SUBMIT
                            </button>
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
