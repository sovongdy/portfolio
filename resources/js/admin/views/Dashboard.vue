<template>
    <section>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h2>
        <p class="mt-2 text-sm text-slate-600">Overview of your portfolio content.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <article
                v-for="card in cards"
                :key="card.key"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <p class="text-xs uppercase tracking-[0.16em] text-slate-500">{{ card.label }}</p>
                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ stats[card.key] ?? 0 }}</p>
            </article>
        </div>
    </section>
</template>

<script setup>
import { onMounted, reactive } from 'vue';
import api from '../api';

const stats = reactive({
    experiences: 0,
    educations: 0,
    posts: 0,
    published_posts: 0,
    achievements: 0,
});

const cards = [
    { key: 'experiences', label: 'Experiences' },
    { key: 'educations', label: 'Educations' },
    { key: 'posts', label: 'Posts' },
    { key: 'published_posts', label: 'Published Posts' },
    { key: 'achievements', label: 'Achievements' },
];

onMounted(async () => {
    const { data } = await api.get('/api/admin/dashboard');
    Object.assign(stats, data.counts);
});
</script>
