<template>
    <div class="admin-theme min-h-screen overflow-x-hidden bg-[#f4f6fb] text-slate-800 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto min-h-screen w-full">
            <aside
                :class="[
                    'fixed inset-y-0 left-0 z-40 h-screen w-[82vw] max-w-[260px] overflow-y-auto border-r border-slate-200 bg-white px-4 py-5 shadow-sm transition-transform duration-300 dark:border-slate-700 dark:bg-slate-900 md:w-[260px] md:max-w-none md:translate-x-0',
                    mobileOpen ? 'translate-x-0' : '-translate-x-full'
                ]"
            >
                <div class="flex items-center justify-between px-2">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400 dark:text-slate-500">Soft UI Dashboard</p>
                        <h1 class="mt-1 text-lg font-bold text-slate-800 dark:text-slate-100">Portfolio Admin</h1>
                    </div>
                    <button type="button" class="rounded-lg border border-slate-200 px-2 py-1 text-slate-500 dark:border-slate-700 dark:text-slate-300 md:hidden" @click="mobileOpen = false">X</button>
                </div>

                <nav class="mt-7 space-y-1">
                    <RouterLink
                        v-for="item in navItems"
                        :key="item.to"
                        :to="item.to"
                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                        active-class="bg-white text-cyan-500 shadow-sm ring-1 ring-slate-200 dark:bg-slate-800 dark:text-cyan-300 dark:ring-slate-700"
                        @click="mobileOpen = false"
                    >
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400 group-[.router-link-active]:bg-cyan-500 group-[.router-link-active]:text-white">
                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                <path :d="item.icon" />
                            </svg>
                        </span>
                        <span>{{ item.label }}</span>
                    </RouterLink>
                </nav>

                <div class="mt-8 rounded-2xl bg-gradient-to-br from-slate-700 to-slate-900 p-4 text-white shadow-lg">
                    <p class="text-xs uppercase tracking-[0.16em] text-slate-300">Need help?</p>
                    <p class="mt-1 text-sm font-semibold">Use Profile and Timeline to keep your public site updated.</p>
                </div>

                <button
                    type="button"
                    @click="logout"
                    class="mt-4 w-full rounded-xl bg-slate-900 px-3 py-2.5 text-sm font-semibold text-white hover:bg-slate-700"
                >
                    Sign Out
                </button>
            </aside>

            <div v-if="mobileOpen" class="fixed inset-0 z-30 bg-slate-900/35 md:hidden" @click="mobileOpen = false"></div>

            <div class="min-w-0 flex-1 md:pl-[260px]">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-[#f4f6fb]/95 px-3 py-3 backdrop-blur dark:border-slate-700 dark:bg-slate-950/95 sm:px-4 md:px-7 md:py-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 md:hidden"
                                @click="mobileOpen = true"
                                aria-label="Open menu"
                            >
                                <svg viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="2" stroke-linecap="round">
                                    <path d="M4 7h16M4 12h16M4 17h16" />
                                </svg>
                            </button>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Pages / <span class="font-semibold text-slate-700 dark:text-slate-200">{{ currentTitle }}</span></p>
                                <p class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ currentTitle }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="toggleTheme"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                                :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                                :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                            >
                                <svg v-if="!isDark" viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true">
                                    <path d="M6.76 4.84 5.34 3.42 3.92 4.84l1.42 1.42 1.42-1.42Zm10.48 0 1.42-1.42 1.42 1.42-1.42 1.42-1.42-1.42ZM12 4V1h-1v3h1Zm0 19v-3h-1v3h1ZM4 13H1v-1h3v1Zm22 0h-3v-1h3v1ZM6.76 19.16l-1.42 1.42-1.42-1.42 1.42-1.42 1.42 1.42Zm13.9 1.42-1.42-1.42 1.42-1.42 1.42 1.42-1.42 1.42ZM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Z"/>
                                </svg>
                                <svg v-else viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true">
                                    <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 1 0 9.8 9.8Z"/>
                                </svg>
                            </button>
                            <div class="relative hidden md:block">
                                <input
                                    type="text"
                                    placeholder="Type here..."
                                    class="w-52 rounded-xl border border-slate-200 bg-white py-2 pl-9 pr-3 text-sm text-slate-700 outline-none focus:border-cyan-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500"
                                >
                                <svg viewBox="0 0 24 24" class="absolute left-3 top-2.5 h-4 w-4 fill-none stroke-slate-400 dark:stroke-slate-500" stroke-width="2">
                                    <path d="m21 21-4.3-4.3m1.3-5.2a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
                                </svg>
                            </div>
                            <a href="/" target="_blank" rel="noopener" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">View Site</a>
                        </div>
                    </div>
                </header>

                <main class="p-3 sm:p-4 md:p-7">
                    <RouterView />
                </main>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink, RouterView, useRoute } from 'vue-router';
import api from './api';

const mobileOpen = ref(false);
const isDark = ref(false);
const route = useRoute();

const navItems = [
    { label: 'Dashboard', to: '/', icon: 'M3 13h8V3H3v10Zm10 8h8v-6h-8v6ZM3 21h8v-6H3v6Zm10-10h8V3h-8v8Z' },
    { label: 'Profile', to: '/profile', icon: 'M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.4 0-8 2-8 4.5V21h16v-2.5c0-2.5-3.6-4.5-8-4.5Z' },
    { label: 'Timeline', to: '/timeline', icon: 'M5 4h14v2H5V4Zm0 7h9v2H5v-2Zm0 7h14v2H5v-2Zm11-7h3v3h-3v-3Z' },
    { label: 'Blog', to: '/posts', icon: 'M5 3h14a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V5a2 2 0 0 1 2-2Z' },
    { label: 'Achievement', to: '/achievement', icon: 'm12 2 2.9 5.9 6.5 1-4.7 4.6 1.1 6.5L12 17l-5.8 3 1.1-6.5L2.6 9l6.5-1L12 2Z' },
    { label: 'Users', to: '/users', icon: 'M16 11c1.66 0 3-1.79 3-4s-1.34-4-3-4-3 1.79-3 4 1.34 4 3 4ZM8 11c1.66 0 3-1.79 3-4S9.66 3 8 3 5 4.79 5 7s1.34 4 3 4Zm0 2c-2.67 0-8 1.34-8 4v2h10v-2c0-1.03.39-1.95 1.02-2.74C10.13 13.46 8.9 13 8 13Zm8 0c-.9 0-2.13.46-3.02 1.26.63.79 1.02 1.71 1.02 2.74v2h10v-2c0-2.66-5.33-4-8-4Z' },
];

const currentTitle = computed(() => {
    const found = navItems.find((item) => item.to === route.path);
    return found ? found.label : 'Dashboard';
});

function applyTheme(value) {
    isDark.value = value;
    document.documentElement.classList.toggle('dark', value);
    localStorage.setItem('admin_theme', value ? 'dark' : 'light');
}

function toggleTheme() {
    applyTheme(!isDark.value);
}

onMounted(() => {
    const saved = localStorage.getItem('admin_theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(saved ? saved === 'dark' : prefersDark);
});

async function logout() {
    await api.post('/logout');
    window.location.href = '/login';
}
</script>

<style>
.dark .admin-theme [class*='bg-white'] {
    background-color: rgb(15 23 42 / 0.88) !important;
}

.dark .admin-theme [class*='border-slate-200'] {
    border-color: rgb(51 65 85 / 0.9) !important;
}

.dark .admin-theme [class*='text-slate-900'],
.dark .admin-theme [class*='text-slate-800'],
.dark .admin-theme [class*='text-slate-700'] {
    color: rgb(226 232 240) !important;
}

.dark .admin-theme [class*='text-slate-600'],
.dark .admin-theme [class*='text-slate-500'],
.dark .admin-theme [class*='text-slate-400'] {
    color: rgb(148 163 184) !important;
}

.dark .admin-theme [class*='bg-slate-50'] {
    background-color: rgb(30 41 59 / 0.55) !important;
}

.dark .admin-theme .ios-input {
    background: rgb(15 23 42 / 0.9) !important;
    border-color: rgb(71 85 105) !important;
    color: rgb(226 232 240) !important;
}

.dark .admin-theme .ios-input:focus {
    border-color: rgb(6 182 212) !important;
    box-shadow: 0 0 0 3px rgb(6 182 212 / 0.22) !important;
}

.dark .admin-theme .ios-btn-secondary {
    background: rgb(30 41 59) !important;
    border-color: rgb(71 85 105) !important;
    color: rgb(226 232 240) !important;
}

.dark .admin-theme .timeline-editor .ql-toolbar.ql-snow,
.dark .admin-theme .timeline-editor .ql-container.ql-snow {
    background: rgb(15 23 42) !important;
    border-color: rgb(71 85 105) !important;
}

.dark .admin-theme .timeline-editor .ql-editor {
    color: rgb(226 232 240) !important;
}

.dark .admin-theme .timeline-editor .ql-editor.ql-blank::before {
    color: rgb(100 116 139) !important;
}
</style>


