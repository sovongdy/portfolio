<template>
    <section class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Content Studio</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Blog Manager</h2>
            <p class="mt-2 text-sm text-slate-600">Create drafts or publish articles for your blog.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-5">
            <article class="xl:col-span-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <form class="space-y-4" @submit.prevent="save">
                    <input v-model="form.title" placeholder="Title" class="ios-input w-full">
                    <input v-model="form.slug" placeholder="Slug (optional)" class="ios-input w-full">
                    <textarea v-model="form.excerpt" rows="2" placeholder="Excerpt" class="ios-input w-full" />
                    <textarea v-model="form.image_url" rows="3" placeholder="Image URLs (one per line or comma-separated)" class="ios-input w-full" />
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <label class="mb-1 block text-sm font-medium text-slate-700">Image Uploads</label>
                        <input
                            type="file"
                            accept="image/*"
                            multiple
                            @change="onImageFilesChange"
                            class="ios-input w-full file:mr-3 file:rounded-xl file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white"
                        >
                        <p class="mt-1 text-xs text-slate-500">Upload multiple images (max 4MB each).</p>
                    </div>
                    <textarea v-model="form.content" rows="10" placeholder="Content" class="ios-input w-full" />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <select v-model="form.status" class="ios-input">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                        <input v-model="form.published_at" type="datetime-local" class="ios-input">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button class="ios-btn-primary">{{ form.id ? 'Update' : 'Create' }} Blog</button>
                        <button v-if="form.id" type="button" @click="resetForm" class="ios-btn-secondary">Cancel Edit</button>
                    </div>
                </form>
            </article>

            <article class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <h3 class="mb-4 text-lg font-semibold text-slate-900">All Blogs</h3>
                <div class="space-y-3">
                    <div v-for="post in posts" :key="post.id" class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <h4 class="font-semibold text-slate-900">{{ post.title }}</h4>
                        <p class="mt-1 text-xs uppercase tracking-[0.14em] text-slate-500">{{ post.status }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="edit(post)" class="ios-btn-secondary">Edit</button>
                            <button @click="remove(post.id)" class="ios-btn-danger">Delete</button>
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

const posts = ref([]);
const imageFiles = ref([]);

const initialState = {
    id: null,
    title: '',
    slug: '',
    excerpt: '',
    image_url: '',
    content: '',
    status: 'draft',
    published_at: '',
};

const form = ref({ ...initialState });

const normalizeDateTimeLocal = (dateTime) => {
    if (!dateTime) {
        return '';
    }

    return dateTime.slice(0, 16);
};

const load = async () => {
    const { data } = await api.get('/api/admin/posts');
    posts.value = data;
};

const resetForm = () => {
    form.value = { ...initialState };
    imageFiles.value = [];
};

const edit = (post) => {
    form.value = {
        ...post,
        published_at: normalizeDateTimeLocal(post.published_at),
    };
    imageFiles.value = [];
};

const onImageFilesChange = (event) => {
    imageFiles.value = Array.from(event.target.files ?? []);
};

const save = async () => {
    const formData = new FormData();
    if (form.value.id) {
        formData.append('_method', 'PUT');
    }

    formData.append('title', form.value.title ?? '');
    formData.append('slug', form.value.slug ?? '');
    formData.append('excerpt', form.value.excerpt ?? '');
    formData.append('image_url', form.value.image_url ?? '');
    formData.append('content', form.value.content ?? '');
    formData.append('status', form.value.status ?? 'draft');
    formData.append(
        'published_at',
        form.value.published_at ? `${form.value.published_at.replace('T', ' ')}:00` : ''
    );

    imageFiles.value.forEach((file) => formData.append('image_files[]', file));

    if (form.value.id) {
        await api.post(`/api/admin/posts/${form.value.id}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
    } else {
        await api.post('/api/admin/posts', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
    }

    resetForm();
    await load();
};

const remove = async (id) => {
    await api.delete(`/api/admin/posts/${id}`);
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








