<template>
    <section class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Resume Builder</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Timeline Manager</h2>
            <p class="mt-2 text-sm text-slate-600">Manage work experiences and education history.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-900">Work Experience</h3>
                    <button type="button" @click="resetExperience" class="ios-btn-secondary">New</button>
                </div>

                <form class="space-y-3" @submit.prevent="saveExperience">
                    <input v-model="experienceForm.role" placeholder="Role" class="ios-input w-full">
                    <input v-model="experienceForm.company" placeholder="Company" class="ios-input w-full">
                    <input v-model="experienceForm.location" placeholder="Location" class="ios-input w-full">
                    <div class="grid grid-cols-2 gap-3">
                        <input v-model="experienceForm.start_date" type="date" class="ios-input">
                        <input v-model="experienceForm.end_date" type="date" class="ios-input">
                    </div>
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                        <input v-model="experienceForm.is_current" type="checkbox" class="rounded border-slate-300 text-slate-700">
                        Current role
                    </label>

                    <QuillEditor
                        class="timeline-editor"
                        :key="experienceEditorKey"
                        v-model:content="experienceForm.description"
                        content-type="html"
                        :toolbar="quillToolbar"
                        theme="snow"
                        placeholder="Describe your experience..."
                    />

                    <button class="ios-btn-primary w-full sm:w-auto">
                        {{ experienceForm.id ? 'Update' : 'Create' }} Experience
                    </button>
                </form>

                <div class="mt-6 space-y-3">
                    <div v-for="item in experiences" :key="item.id" class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <h4 class="font-semibold text-slate-900">{{ item.role }} - {{ item.company }}</h4>
                        <p class="text-sm text-slate-500">{{ formatTimelinePeriod(item.start_date, item.end_date, item.is_current) }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="editExperience(item)" class="ios-btn-secondary">Edit</button>
                            <button @click="removeExperience(item.id)" class="ios-btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-900">Education</h3>
                    <button type="button" @click="resetEducation" class="ios-btn-secondary">New</button>
                </div>

                <form class="space-y-3" @submit.prevent="saveEducation">
                    <input v-model="educationForm.school" placeholder="School" class="ios-input w-full">
                    <input v-model="educationForm.degree" placeholder="Degree" class="ios-input w-full">
                    <input v-model="educationForm.field_of_study" placeholder="Field of Study" class="ios-input w-full">
                    <input v-model="educationForm.location" placeholder="Location" class="ios-input w-full">
                    <div class="grid grid-cols-2 gap-3">
                        <input v-model="educationForm.start_date" type="date" class="ios-input">
                        <input v-model="educationForm.end_date" type="date" class="ios-input">
                    </div>
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                        <input v-model="educationForm.is_current" type="checkbox" class="rounded border-slate-300 text-slate-700">
                        Currently studying
                    </label>

                    <QuillEditor
                        class="timeline-editor"
                        :key="educationEditorKey"
                        v-model:content="educationForm.description"
                        content-type="html"
                        :toolbar="quillToolbar"
                        theme="snow"
                        placeholder="Describe your education..."
                    />

                    <button class="ios-btn-primary w-full sm:w-auto">
                        {{ educationForm.id ? 'Update' : 'Create' }} Education
                    </button>
                </form>

                <div class="mt-6 space-y-3">
                    <div v-for="item in educations" :key="item.id" class="rounded-2xl border border-slate-200/80 bg-white p-4">
                        <h4 class="font-semibold text-slate-900">{{ item.degree || 'Education' }} - {{ item.school }}</h4>
                        <p class="text-sm text-slate-500">{{ formatTimelinePeriod(item.start_date, item.end_date, item.is_current) }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="editEducation(item)" class="ios-btn-secondary">Edit</button>
                            <button @click="removeEducation(item.id)" class="ios-btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-xl font-semibold text-slate-900">Certificates</h3>
                <button type="button" @click="resetCertificate" class="ios-btn-secondary">New</button>
            </div>

            <form class="space-y-3" @submit.prevent="saveCertificate">
                <input v-model="certificateForm.title" placeholder="Certificate Title" class="ios-input w-full">
                <input v-model="certificateForm.issuer" placeholder="Issuer (e.g. Coursera, Google)" class="ios-input w-full">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                    <input v-model="certificateForm.issued_at" type="date" class="ios-input">
                    <input v-model="certificateForm.expires_at" type="date" class="ios-input">
                    <input v-model="certificateForm.sort_order" type="number" min="0" placeholder="Sort Order" class="ios-input">
                </div>
                <input v-model="certificateForm.credential_id" placeholder="Credential ID (optional)" class="ios-input w-full">
                <input v-model="certificateForm.credential_url" placeholder="Credential URL (optional)" class="ios-input w-full">
                <input v-model="certificateForm.certificate_image_url" placeholder="Certificate Image URL (optional)" class="ios-input w-full">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Certificate Image Upload</label>
                    <input
                        ref="certificateImageInput"
                        type="file"
                        accept="image/*"
                        @change="onCertificateImageChange"
                        class="ios-input w-full file:mr-3 file:rounded-xl file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white"
                    >
                    <p class="mt-1 text-xs text-slate-500">Upload image (max 4MB).</p>
                </div>
                <textarea v-model="certificateForm.description" rows="4" placeholder="Description (optional)" class="ios-input w-full"></textarea>

                <button class="ios-btn-primary w-full sm:w-auto">
                    {{ certificateForm.id ? 'Update' : 'Create' }} Certificate
                </button>
            </form>

            <div class="mt-6 space-y-3">
                <div v-for="item in certificates" :key="item.id" class="rounded-2xl border border-slate-200/80 bg-white p-4">
                    <h4 class="font-semibold text-slate-900">{{ item.title }}</h4>
                    <p class="text-sm text-slate-500">
                        {{ item.issuer || 'Unknown issuer' }}
                        <span v-if="item.issued_at"> - {{ formatMonthYear(item.issued_at) }}</span>
                        <span v-if="item.expires_at"> to {{ formatMonthYear(item.expires_at) }}</span>
                    </p>
                    <p v-if="item.credential_id" class="mt-1 text-xs text-slate-500">Credential ID: {{ item.credential_id }}</p>
                    <p v-if="item.certificate_image_url" class="mt-1 text-xs text-cyan-600">Image attached</p>
                    <div class="mt-3 flex gap-2">
                        <button @click="editCertificate(item)" class="ios-btn-secondary">Edit</button>
                        <button @click="removeCertificate(item.id)" class="ios-btn-danger">Delete</button>
                    </div>
                </div>
            </div>
        </article>
    </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '../api';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

const experiences = ref([]);
const educations = ref([]);
const certificates = ref([]);

const initialExperience = {
    id: null,
    role: '',
    company: '',
    location: '',
    start_date: '',
    end_date: '',
    is_current: false,
    description: '',
};

const initialEducation = {
    id: null,
    school: '',
    degree: '',
    field_of_study: '',
    location: '',
    start_date: '',
    end_date: '',
    is_current: false,
    description: '',
};

const initialCertificate = {
    id: null,
    title: '',
    issuer: '',
    issued_at: '',
    expires_at: '',
    credential_id: '',
    credential_url: '',
    certificate_image_url: '',
    description: '',
    sort_order: 0,
};

const experienceForm = ref({ ...initialExperience });
const educationForm = ref({ ...initialEducation });
const certificateForm = ref({ ...initialCertificate });
const certificateImageFile = ref(null);
const certificateImageInput = ref(null);
const experienceEditorKey = ref(0);
const educationEditorKey = ref(0);

const quillToolbar = [
    [{ header: [3, false] }],
    ['bold', 'italic', 'underline'],
    [{ list: 'ordered' }, { list: 'bullet' }],
    ['link', 'clean'],
];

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

const formatMonthYear = (value) => {
    const normalized = normalizeDateInput(value);
    if (!normalized) {
        return 'N/A';
    }

    const date = new Date(`${normalized}T00:00:00`);
    if (Number.isNaN(date.getTime())) {
        return normalized;
    }

    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        year: 'numeric',
    }).format(date);
};

const formatTimelinePeriod = (startDate, endDate, isCurrent) => {
    const start = formatMonthYear(startDate);
    const end = isCurrent ? 'Present' : formatMonthYear(endDate);
    return `${start} - ${end}`;
};

const load = async () => {
    const [expRes, eduRes, certRes] = await Promise.all([
        api.get('/api/admin/experiences'),
        api.get('/api/admin/educations'),
        api.get('/api/admin/certificates'),
    ]);

    experiences.value = expRes.data;
    educations.value = eduRes.data;
    certificates.value = certRes.data;
};

const resetExperience = () => {
    experienceForm.value = { ...initialExperience };
    experienceEditorKey.value += 1;
};

const resetEducation = () => {
    educationForm.value = { ...initialEducation };
    educationEditorKey.value += 1;
};

const resetCertificate = () => {
    certificateForm.value = { ...initialCertificate };
    certificateImageFile.value = null;
    if (certificateImageInput.value) {
        certificateImageInput.value.value = '';
    }
};

const editExperience = (item) => {
    experienceForm.value = {
        ...item,
        start_date: normalizeDateInput(item.start_date),
        end_date: normalizeDateInput(item.end_date),
    };
};

const editEducation = (item) => {
    educationForm.value = {
        ...item,
        start_date: normalizeDateInput(item.start_date),
        end_date: normalizeDateInput(item.end_date),
    };
};

const editCertificate = (item) => {
    certificateForm.value = {
        ...item,
        issued_at: normalizeDateInput(item.issued_at),
        expires_at: normalizeDateInput(item.expires_at),
        sort_order: item.sort_order ?? 0,
    };
    certificateImageFile.value = null;
    if (certificateImageInput.value) {
        certificateImageInput.value.value = '';
    }
};

const onCertificateImageChange = (event) => {
    certificateImageFile.value = event.target.files?.[0] ?? null;
};

const saveExperience = async () => {
    if (experienceForm.value.id) {
        await api.put(`/api/admin/experiences/${experienceForm.value.id}`, experienceForm.value);
    } else {
        await api.post('/api/admin/experiences', experienceForm.value);
    }

    resetExperience();
    await load();
};

const saveEducation = async () => {
    if (educationForm.value.id) {
        await api.put(`/api/admin/educations/${educationForm.value.id}`, educationForm.value);
    } else {
        await api.post('/api/admin/educations', educationForm.value);
    }

    resetEducation();
    await load();
};

const saveCertificate = async () => {
    const formData = new FormData();
    const isUpdate = Boolean(certificateForm.value.id);
    if (isUpdate) {
        formData.append('_method', 'PUT');
    }
    formData.append('title', certificateForm.value.title ?? '');
    formData.append('issuer', certificateForm.value.issuer ?? '');
    formData.append('issued_at', certificateForm.value.issued_at ?? '');
    formData.append('expires_at', certificateForm.value.expires_at ?? '');
    formData.append('credential_id', certificateForm.value.credential_id ?? '');
    formData.append('credential_url', certificateForm.value.credential_url ?? '');
    formData.append('certificate_image_url', certificateForm.value.certificate_image_url ?? '');
    formData.append('description', certificateForm.value.description ?? '');
    formData.append('sort_order', String(Number(certificateForm.value.sort_order || 0)));
    if (certificateImageFile.value) {
        formData.append('certificate_image_file', certificateImageFile.value);
    }

    if (isUpdate) {
        await api.post(`/api/admin/certificates/${certificateForm.value.id}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
    } else {
        await api.post('/api/admin/certificates', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
    }

    resetCertificate();
    await load();
};

const removeExperience = async (id) => {
    await api.delete(`/api/admin/experiences/${id}`);
    await load();
};

const removeEducation = async (id) => {
    await api.delete(`/api/admin/educations/${id}`);
    await load();
};

const removeCertificate = async (id) => {
    await api.delete(`/api/admin/certificates/${id}`);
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

:deep(.timeline-editor .ql-toolbar.ql-snow) {
    border: 1px solid rgb(203 213 225);
    border-bottom: 0;
    border-radius: 0.9rem 0.9rem 0 0;
    background: linear-gradient(180deg, rgb(248 250 252), rgb(241 245 249));
    padding: 0.5rem 0.625rem;
}

:deep(.timeline-editor .ql-container.ql-snow) {
    border: 1px solid rgb(203 213 225);
    border-radius: 0 0 0.9rem 0.9rem;
    background: rgb(255 255 255);
    min-height: 180px;
}

:deep(.timeline-editor .ql-editor) {
    min-height: 180px;
    font-size: 0.925rem;
    line-height: 1.6;
    color: rgb(30 41 59);
    padding: 0.875rem 1rem;
}

:deep(.timeline-editor .ql-editor.ql-blank::before) {
    color: rgb(148 163 184);
    font-style: normal;
}

:deep(.timeline-editor .ql-container.ql-snow:focus-within) {
    border-color: rgb(6 182 212);
    box-shadow: 0 0 0 3px rgb(6 182 212 / 0.18);
}
</style>









