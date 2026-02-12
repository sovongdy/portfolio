<template>
    <section class="space-y-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Achivement Manager</h2>
            <p class="mt-2 text-sm text-slate-600">Create and manage project achivements for the public section.</p>
        </div>

        <div class="grid gap-8 xl:grid-cols-5">
            <article class="xl:col-span-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="space-y-4" @submit.prevent="save">
                    <p v-if="errorMessage" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
                        {{ errorMessage }}
                    </p>
                    <input v-model="form.title" placeholder="Achievement title" class="w-full rounded-lg border-slate-300 text-sm">
                    <textarea v-model="form.summary" rows="5" placeholder="Summary / impact" class="w-full rounded-lg border-slate-300 text-sm" />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input v-model="form.project_url" placeholder="Project URL (optional)" class="rounded-lg border-slate-300 text-sm">
                        <input v-model="form.achieved_at" type="date" class="rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input v-model.number="form.sort_order" type="number" min="0" placeholder="Sort order" class="rounded-lg border-slate-300 text-sm">
                        <select v-model="form.status" class="rounded-lg border-slate-300 text-sm">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                            {{ form.id ? 'Update' : 'Create' }} Achivement
                        </button>
                        <button
                            v-if="form.id"
                            type="button"
                            @click="resetForm"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                        >
                            Cancel Edit
                        </button>
                    </div>
                </form>
            </article>

            <article class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-semibold">All Achivements</h3>
                <div class="space-y-3">
                    <div v-for="item in achievements" :key="item.id" class="rounded-xl border border-slate-200 p-4">
                        <h4 class="font-semibold text-slate-900">{{ item.title }}</h4>
                        <p class="mt-1 text-xs uppercase tracking-[0.12em] text-slate-500">{{ item.status }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ item.achieved_at ? item.achieved_at.slice(0, 10) : 'No date' }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="edit(item)" class="rounded border border-slate-300 px-3 py-1 text-xs text-slate-700">Edit</button>
                            <button @click="remove(item.id)" class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-700">Delete</button>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '../api';

const achievements = ref([]);

const initialState = {
    id: null,
    title: '',
    summary: '',
    project_url: '',
    achieved_at: '',
    sort_order: 0,
    status: 'draft',
};

const form = ref({ ...initialState });
const errorMessage = ref('');

const normalizeDateInput = (value) => {
    if (!value) {
        return '';
    }

    if (typeof value === 'string') {
        return value.includes('T') ? value.split('T')[0] : value.slice(0, 10);
    }

    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? '' : date.toISOString().slice(0, 10);
};

const load = async () => {
    const { data } = await api.get('/api/admin/achievements');
    achievements.value = data;
};

const resetForm = () => {
    form.value = { ...initialState };
    errorMessage.value = '';
};

const edit = (item) => {
    form.value = {
        ...item,
        achieved_at: normalizeDateInput(item.achieved_at),
    };
};

const save = async () => {
    errorMessage.value = '';

    const payload = {
        title: form.value.title?.trim() || '',
        summary: form.value.summary?.trim() || null,
        project_url: form.value.project_url?.trim() || null,
        achieved_at: form.value.achieved_at || null,
        sort_order: Number.isFinite(Number(form.value.sort_order)) ? Number(form.value.sort_order) : 0,
        status: form.value.status || 'draft',
    };

    try {
        if (form.value.id) {
            await api.put(`/api/admin/achievements/${form.value.id}`, payload);
        } else {
            await api.post('/api/admin/achievements', payload);
        }

        resetForm();
        await load();
    } catch (error) {
        const firstError = error?.response?.data?.errors
            ? Object.values(error.response.data.errors)[0]?.[0]
            : null;
        errorMessage.value = firstError || 'Unable to save achievement. Please check your input.';
    }
};

const remove = async (id) => {
    await api.delete(`/api/admin/achievements/${id}`);
    await load();
};

onMounted(load);
</script>
