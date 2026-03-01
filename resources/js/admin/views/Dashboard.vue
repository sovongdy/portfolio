<template>
    <section class="space-y-5">
        <div class="grid gap-4 xl:grid-cols-4">
            <article v-for="card in cards" :key="card.key" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ card.label }}</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ stats[card.key] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-emerald-500">+ updated</p>
                    </div>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-fuchsia-500 to-violet-500 text-white shadow-sm">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                            <path :d="card.icon" />
                        </svg>
                    </span>
                </div>
            </article>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Built by developers</p>
                <h3 class="mt-1 text-2xl font-bold text-slate-900">Portfolio Control Center</h3>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    Manage your profile, timeline, blog, and achievements from a single dashboard. All content updates sync directly to the public site.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <RouterLink to="/profile" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Edit Profile</RouterLink>
                    <RouterLink to="/timeline" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Manage Timeline</RouterLink>
                </div>
            </article>

            <article class="rounded-2xl bg-gradient-to-br from-fuchsia-500 via-purple-500 to-indigo-600 p-5 text-white shadow-sm">
                <p class="text-xs uppercase tracking-[0.14em] text-fuchsia-100">Status</p>
                <h3 class="mt-2 text-xl font-bold">Publishing Ready</h3>
                <p class="mt-2 text-sm text-fuchsia-100/90">Your admin panel is configured for draft and published workflows.</p>
            </article>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900">Content Mix</h3>
                <div class="mt-4 space-y-3">
                    <div v-for="item in chartRows" :key="item.label" class="grid grid-cols-[96px_1fr_44px] items-center gap-2 sm:grid-cols-[120px_1fr_56px] sm:gap-3">
                        <span class="text-sm font-medium text-slate-600">{{ item.label }}</span>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-gradient-to-r from-fuchsia-500 to-violet-500" :style="{ width: `${item.percent}%` }"></div>
                        </div>
                        <span class="text-right text-[11px] text-slate-500 sm:text-xs">{{ item.value }}</span>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900">Quick Access</h3>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <RouterLink to="/posts" class="rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Blog</RouterLink>
                    <RouterLink to="/achivement" class="rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Achivements</RouterLink>
                    <RouterLink to="/timeline" class="rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Timeline</RouterLink>
                    <RouterLink to="/profile" class="rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Profile</RouterLink>
                </div>
            </article>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, reactive } from 'vue';
import { RouterLink } from 'vue-router';
import api from '../api';

const stats = reactive({
    experiences: 0,
    educations: 0,
    posts: 0,
    published_posts: 0,
    achievements: 0,
});

const cards = [
    { key: 'posts', label: "Blog Posts", icon: 'M5 3h14a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V5a2 2 0 0 1 2-2Z' },
    { key: 'published_posts', label: "Today's Users", icon: 'M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.4 0-8 2-8 4.5V21h16v-2.5c0-2.5-3.6-4.5-8-4.5Z' },
    { key: 'achievements', label: 'New Clients', icon: 'm12 2 2.9 5.9 6.5 1-4.7 4.6 1.1 6.5L12 17l-5.8 3 1.1-6.5L2.6 9l6.5-1L12 2Z' },
    { key: 'experiences', label: 'Sales', icon: 'M4 19h16v2H4v-2Zm2-2V9h3v8H6Zm5 0V5h3v12h-3Zm5 0v-6h3v6h-3Z' },
];

const chartRows = computed(() => {
    const total = Math.max(
        1,
        stats.posts + stats.published_posts + stats.experiences + stats.educations + stats.achievements
    );

    const mapPercent = (value) => Math.round((value / total) * 100);

    return [
        { label: 'Blog', value: stats.posts, percent: mapPercent(stats.posts) },
        { label: 'Published', value: stats.published_posts, percent: mapPercent(stats.published_posts) },
        { label: 'Experiences', value: stats.experiences, percent: mapPercent(stats.experiences) },
        { label: 'Educations', value: stats.educations, percent: mapPercent(stats.educations) },
        { label: 'Achievements', value: stats.achievements, percent: mapPercent(stats.achievements) },
    ];
});

// onMounted(async () => {
//     const { data } = await api.get('/api/admin/dashboard');
//     Object.assign(stats, data.counts);
// });
</script>

