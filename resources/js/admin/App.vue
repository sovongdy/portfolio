<template>
    <div class="min-h-screen md:flex">
        <aside class="w-full border-b border-slate-200 bg-white p-4 md:w-64 md:border-b-0 md:border-r">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Admin</p>
                <h1 class="mt-1 text-xl font-bold tracking-tight text-slate-900">Portfolio CMS</h1>
            </div>

            <nav class="space-y-1">
                <RouterLink
                    v-for="item in navItems"
                    :key="item.to"
                    :to="item.to"
                    class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                    active-class="bg-slate-900 text-white hover:bg-slate-900 hover:text-white"
                >
                    {{ item.label }}
                </RouterLink>
            </nav>

            <button
                type="button"
                @click="logout"
                class="mt-8 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
            >
                Logout
            </button>
        </aside>

        <main class="flex-1 p-4 md:p-8">
            <RouterView />
        </main>
    </div>
</template>

<script setup>
import { RouterLink, RouterView } from 'vue-router';
import api from './api';

const navItems = [
    { label: 'Dashboard', to: '/' },
    { label: 'Profile', to: '/profile' },
    { label: 'Timeline', to: '/timeline' },
    { label: 'Posts', to: '/posts' },
    { label: 'Achivement', to: '/achivement' },
];

async function logout() {
    await api.post('/logout');
    window.location.href = '/login';
}
</script>
