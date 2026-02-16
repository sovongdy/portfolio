<template>
    <section class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Public Identity</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Profile</h2>
            <p class="mt-2 text-sm text-slate-600">Update personal details shown on public pages.</p>
        </div>

        <form class="space-y-6" @submit.prevent="save">
            <div class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-2 md:p-6">
                <Field v-model="form.name" label="Name" required />
                <Field v-model="form.date_of_birth" label="Date of Birth" type="date" />
                <Field v-model="form.place_of_birth" label="Place of Birth" />
                <Field v-model="form.current_address" label="Current Address" />

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Marital Status</label>
                    <select v-model="form.marital_status" class="ios-input w-full">
                        <option value="">Select status</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Gender</label>
                    <select v-model="form.gender" class="ios-input w-full">
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <Field v-model="form.headline" label="Headline" />
                <Field v-model="form.status" label="Status" />
                <Field v-model="form.location" label="Location" />
                <Field v-model="form.email" label="Email" type="email" />
                <Field v-model="form.phone" label="Phone" />

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Photo URLs (Slideshow)</label>
                    <textarea
                        v-model="form.photo_url"
                        rows="4"
                        placeholder="/images/photo-1.jpg&#10;/images/photo-2.jpg&#10;https://example.com/photo-3.jpg"
                        class="ios-input w-full"
                    />
                    <p class="mt-1 text-xs text-slate-500">Use one image URL per line, or comma-separated values.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Photo Upload (Slideshow)</label>
                    <input
                        type="file"
                        accept="image/*"
                        multiple
                        @change="onPhotoFilesChange"
                        class="ios-input w-full file:mr-3 file:rounded-xl file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white"
                    >
                    <p class="mt-1 text-xs text-slate-500">Upload multiple photos (max 4MB each).</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Logo Upload</label>
                    <input
                        type="file"
                        accept="image/*"
                        @change="onLogoFileChange"
                        class="ios-input w-full file:mr-3 file:rounded-xl file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white"
                    >
                    <p class="mt-1 text-xs text-slate-500">Upload logo image (max 4MB).</p>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Bio</label>
                    <textarea v-model="form.bio" rows="5" class="ios-input w-full" />
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="text-lg font-semibold tracking-tight text-slate-900">Social Links</h3>
                    <button type="button" @click="addSocial" class="ios-btn-secondary">Add Link</button>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(link, index) in form.social_links"
                        :key="index"
                        class="grid gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 md:grid-cols-12"
                    >
                        <input v-model="link.platform" placeholder="Platform" class="ios-input md:col-span-3">
                        <input v-model="link.label" placeholder="Label" class="ios-input md:col-span-3">
                        <input v-model="link.url" placeholder="https://..." class="ios-input md:col-span-5">
                        <button type="button" @click="form.social_links.splice(index, 1)" class="ios-btn-danger md:col-span-1">X</button>
                    </div>
                </div>
            </div>

            <button type="submit" :disabled="saving" class="ios-btn-primary">
                {{ saving ? 'Saving...' : 'Save Profile' }}
            </button>
        </form>
    </section>
</template>

<script setup>
import { defineComponent, h, onMounted, reactive, ref } from 'vue';
import api from '../api';

const saving = ref(false);
const logoFile = ref(null);
const photoFiles = ref([]);
const form = reactive({
    name: '',
    date_of_birth: '',
    place_of_birth: '',
    current_address: '',
    marital_status: '',
    gender: '',
    headline: '',
    status: '',
    location: '',
    bio: '',
    email: '',
    phone: '',
    photo_url: '',
    social_links: [],
});

const Field = defineComponent({
    props: {
        modelValue: { type: String, default: '' },
        label: { type: String, required: true },
        type: { type: String, default: 'text' },
        placeholder: { type: String, default: '' },
        required: { type: Boolean, default: false },
    },
    emits: ['update:modelValue'],
    setup(props, { emit }) {
        return () =>
            h('div', [
                h('label', { class: 'mb-1.5 block text-sm font-medium text-slate-700' }, [
                    props.label,
                    props.required ? ' *' : '',
                ]),
                h('input', {
                    value: props.modelValue,
                    type: props.type,
                    placeholder: props.placeholder,
                    class: 'ios-input w-full',
                    onInput: (event) => emit('update:modelValue', event.target.value),
                }),
            ]);
    },
});

function addSocial() {
    form.social_links.push({
        platform: '',
        label: '',
        url: '',
    });
}

function onLogoFileChange(event) {
    logoFile.value = event.target.files?.[0] ?? null;
}

function onPhotoFilesChange(event) {
    photoFiles.value = Array.from(event.target.files ?? []);
}

async function load() {
    const { data } = await api.get('/api/admin/profile');
    Object.assign(form, {
        name: data.name ?? '',
        date_of_birth: data.date_of_birth ? data.date_of_birth.slice(0, 10) : '',
        place_of_birth: data.place_of_birth ?? '',
        current_address: data.current_address ?? '',
        marital_status: data.marital_status ?? '',
        gender: data.gender ?? '',
        headline: data.headline ?? '',
        status: data.status ?? '',
        location: data.location ?? '',
        bio: data.bio ?? '',
        email: data.email ?? '',
        phone: data.phone ?? '',
        photo_url: data.photo_url ?? '',
        social_links: (data.social_links ?? []).map((link) => ({
            id: link.id,
            platform: link.platform,
            label: link.label,
            url: link.url,
            sort_order: link.sort_order ?? 0,
        })),
    });
}

async function save() {
    saving.value = true;

    try {
        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('name', form.name ?? '');
        formData.append('date_of_birth', form.date_of_birth ?? '');
        formData.append('place_of_birth', form.place_of_birth ?? '');
        formData.append('current_address', form.current_address ?? '');
        formData.append('marital_status', form.marital_status ?? '');
        formData.append('gender', form.gender ?? '');
        formData.append('headline', form.headline ?? '');
        formData.append('status', form.status ?? '');
        formData.append('location', form.location ?? '');
        formData.append('bio', form.bio ?? '');
        formData.append('email', form.email ?? '');
        formData.append('phone', form.phone ?? '');
        formData.append('photo_url', form.photo_url ?? '');

        form.social_links.forEach((link, index) => {
            if (link.id !== undefined && link.id !== null) {
                formData.append(`social_links[${index}][id]`, String(link.id));
            }
            formData.append(`social_links[${index}][platform]`, link.platform ?? '');
            formData.append(`social_links[${index}][label]`, link.label ?? '');
            formData.append(`social_links[${index}][url]`, link.url ?? '');
            formData.append(`social_links[${index}][sort_order]`, String(link.sort_order ?? index));
        });

        if (logoFile.value) {
            formData.append('logo_file', logoFile.value);
        }

        photoFiles.value.forEach((file) => {
            formData.append('photo_files[]', file);
        });

        await api.post('/api/admin/profile', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        logoFile.value = null;
        photoFiles.value = [];
        await load();
    } finally {
        saving.value = false;
    }
}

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
    transition: all 0.2s ease;
}

.ios-btn-primary:hover {
    transform: translateY(-1px);
}

.ios-btn-primary:disabled {
    opacity: 0.6;
}

.ios-btn-secondary {
    border-radius: 0.9rem;
    border: 1px solid rgb(226 232 240);
    background: rgb(248 250 252);
    padding: 0.5rem 0.8rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: rgb(51 65 85);
}

.ios-btn-danger {
    border-radius: 0.8rem;
    border: 1px solid rgb(254 205 211);
    background: rgb(255 241 242);
    padding: 0.5rem;
    font-size: 0.85rem;
    font-weight: 700;
    color: rgb(190 24 93);
}
</style>


