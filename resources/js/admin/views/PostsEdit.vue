<template>
    <section class="space-y-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Post Manager</h2>
            <p class="mt-2 text-sm text-slate-600">Create drafts or publish articles for public blog.</p>
        </div>

        <div class="grid gap-8 xl:grid-cols-5">
            <article class="xl:col-span-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="space-y-4" @submit.prevent="save">
                    <input v-model="form.title" placeholder="Title" class="w-full rounded-lg border-slate-300 text-sm">
                    <input v-model="form.slug" placeholder="Slug (optional)" class="w-full rounded-lg border-slate-300 text-sm">
                    <textarea v-model="form.excerpt" rows="2" placeholder="Excerpt" class="w-full rounded-lg border-slate-300 text-sm" />
                    <textarea v-model="form.image_url" rows="3" placeholder="Image URLs (one per line or comma-separated)" class="w-full rounded-lg border-slate-300 text-sm" />
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Image Uploads</label>
                        <input
                            type="file"
                            accept="image/*"
                            multiple
                            @change="onImageFilesChange"
                            class="w-full rounded-lg border-slate-300 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-white"
                        >
                        <p class="mt-1 text-xs text-slate-500">Upload multiple images (max 4MB each). Uploaded images are added to the list.</p>
                    </div>
                    <textarea v-model="form.content" rows="10" placeholder="Content" class="w-full rounded-lg border-slate-300 text-sm" />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <select v-model="form.status" class="rounded-lg border-slate-300 text-sm">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                        <input v-model="form.published_at" type="datetime-local" class="rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="flex gap-2">
                        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                            {{ form.id ? 'Update' : 'Create' }} Post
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
                <h3 class="mb-4 text-lg font-semibold">All Posts</h3>
                <div class="space-y-3">
                    <div v-for="post in posts" :key="post.id" class="rounded-xl border border-slate-200 p-4">
                        <h4 class="font-semibold text-slate-900">{{ post.title }}</h4>
                        <p class="mt-1 text-xs uppercase tracking-[0.12em] text-slate-500">{{ post.status }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="edit(post)" class="rounded border border-slate-300 px-3 py-1 text-xs text-slate-700">Edit</button>
                            <button @click="remove(post.id)" class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-700">Delete</button>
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
