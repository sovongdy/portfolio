<template>
    <section class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Highlights</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Achievement Manager</h2>
            <p class="mt-2 text-sm text-slate-600">Create and manage project achievements for public pages.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-5">
            <article class="xl:col-span-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <form class="space-y-4" @submit.prevent="save">
                    <p v-if="errorMessage" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ errorMessage }}</p>
                    <input v-model="form.title" placeholder="Achievement title" class="ios-input w-full">
                    <textarea v-model="form.summary" rows="5" placeholder="Summary / impact" class="ios-input w-full" />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input v-model="form.project_url" placeholder="Project URL (optional)" class="ios-input">
                        <input v-model="form.achieved_at" type="date" class="ios-input">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input v-model.number="form.sort_order" type="number" min="0" placeholder="Sort order" class="ios-input">
                        <select v-model="form.status" class="ios-input">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button class="ios-btn-primary">{{ form.id ? 'Update' : 'Create' }} Achievement</button>
                        <button v-if="form.id" type="button" @click="resetForm" class="ios-btn-secondary">Cancel Edit</button>
                    </div>
                </form>
            </article>

            <article class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <h3 class="mb-4 text-lg font-semibold text-slate-900">All Achievements</h3>
                <div class="space-y-3">
                    <div v-for="item in achievements" :key="item.id" class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <h4 class="font-semibold text-slate-900">{{ item.title }}</h4>
                        <p class="mt-1 text-xs uppercase tracking-[0.14em] text-slate-500">{{ item.status }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ item.achieved_at ? item.achieved_at.slice(0, 10) : 'No date' }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="edit(item)" class="ios-btn-secondary">Edit</button>
                            <button @click="remove(item.id)" class="ios-btn-danger">Delete</button>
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

<style scoped>
.ios-input {
    border-radius: 0.9rem;
    border: 1px solid rgb(203 213 225 / 0.9);
    background: rgb(255 255 255 / 0.92);
    padding: 0.6rem 0.8rem;
    font-size: 0.9rem;
    color: rgb(30 41 59);
    outline: none;
    transition: all 0.15s ease;
}

.ios-input:focus {
    border-color: rgb(6 182 212);
    box-shadow: 0 0 0 3px rgb(6 182 212 / 0.18);
}

.ios-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.95rem;
    background: linear-gradient(135deg, rgb(6 182 212), rgb(20 184 166));
    padding: 0.7rem 1.1rem;
    font-size: 0.9rem;
    font-weight: 700;
    color: white;
    box-shadow: 0 10px 18px rgb(6 182 212 / 0.28);
}

.ios-btn-secondary {
    border-radius: 0.9rem;
    border: 1px solid rgb(226 232 240);
    background: rgb(248 250 252);
    padding: 0.45rem 0.8rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: rgb(51 65 85);
}

.ios-btn-danger {
    border-radius: 0.8rem;
    border: 1px solid rgb(254 205 211);
    background: rgb(255 241 242);
    padding: 0.45rem 0.8rem;
    font-size: 0.8rem;
    font-weight: 700;
    color: rgb(190 24 93);
}
</style>








