<template>
    <section class="space-y-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Timeline Manager</h2>
            <p class="mt-2 text-sm text-slate-600">Manage work experiences and education history.</p>
        </div>

        <div class="grid gap-8 xl:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Work Experience</h3>
                    <button
                        type="button"
                        @click="resetExperience"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        New
                    </button>
                </div>

                <form class="space-y-3" @submit.prevent="saveExperience">
                    <input v-model="experienceForm.role" placeholder="Role" class="w-full rounded-lg border-slate-300 text-sm">
                    <input v-model="experienceForm.company" placeholder="Company" class="w-full rounded-lg border-slate-300 text-sm">
                    <input v-model="experienceForm.location" placeholder="Location" class="w-full rounded-lg border-slate-300 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <input v-model="experienceForm.start_date" type="date" class="rounded-lg border-slate-300 text-sm">
                        <input v-model="experienceForm.end_date" type="date" class="rounded-lg border-slate-300 text-sm">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input v-model="experienceForm.is_current" type="checkbox" class="rounded border-slate-300 text-slate-900">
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
                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                        {{ experienceForm.id ? 'Update' : 'Create' }} Experience
                    </button>
                </form>

                <div class="mt-6 space-y-3">
                    <div v-for="item in experiences" :key="item.id" class="rounded-xl border border-slate-200 p-4">
                        <h4 class="font-semibold text-slate-900">{{ item.role }} - {{ item.company }}</h4>
                        <p class="text-sm text-slate-500">{{ formatTimelinePeriod(item.start_date, item.end_date, item.is_current) }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="editExperience(item)" class="rounded border border-slate-300 px-3 py-1 text-xs text-slate-700">Edit</button>
                            <button @click="removeExperience(item.id)" class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-700">Delete</button>
                        </div>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Education</h3>
                    <button
                        type="button"
                        @click="resetEducation"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        New
                    </button>
                </div>

                <form class="space-y-3" @submit.prevent="saveEducation">
                    <input v-model="educationForm.school" placeholder="School" class="w-full rounded-lg border-slate-300 text-sm">
                    <input v-model="educationForm.degree" placeholder="Degree" class="w-full rounded-lg border-slate-300 text-sm">
                    <input v-model="educationForm.field_of_study" placeholder="Field of Study" class="w-full rounded-lg border-slate-300 text-sm">
                    <input v-model="educationForm.location" placeholder="Location" class="w-full rounded-lg border-slate-300 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <input v-model="educationForm.start_date" type="date" class="rounded-lg border-slate-300 text-sm">
                        <input v-model="educationForm.end_date" type="date" class="rounded-lg border-slate-300 text-sm">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input v-model="educationForm.is_current" type="checkbox" class="rounded border-slate-300 text-slate-900">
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
                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                        {{ educationForm.id ? 'Update' : 'Create' }} Education
                    </button>
                </form>

                <div class="mt-6 space-y-3">
                    <div v-for="item in educations" :key="item.id" class="rounded-xl border border-slate-200 p-4">
                        <h4 class="font-semibold text-slate-900">{{ item.degree || 'Education' }} - {{ item.school }}</h4>
                        <p class="text-sm text-slate-500">{{ formatTimelinePeriod(item.start_date, item.end_date, item.is_current) }}</p>
                        <div class="mt-3 flex gap-2">
                            <button @click="editEducation(item)" class="rounded border border-slate-300 px-3 py-1 text-xs text-slate-700">Edit</button>
                            <button @click="removeEducation(item.id)" class="rounded border border-rose-300 px-3 py-1 text-xs text-rose-700">Delete</button>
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
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

const experiences = ref([]);
const educations = ref([]);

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

const experienceForm = ref({ ...initialExperience });
const educationForm = ref({ ...initialEducation });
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
    const [expRes, eduRes] = await Promise.all([
        api.get('/api/admin/experiences'),
        api.get('/api/admin/educations'),
    ]);

    experiences.value = expRes.data;
    educations.value = eduRes.data;
};

const resetExperience = () => {
    experienceForm.value = { ...initialExperience };
    experienceEditorKey.value += 1;
};

const resetEducation = () => {
    educationForm.value = { ...initialEducation };
    educationEditorKey.value += 1;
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

const removeExperience = async (id) => {
    await api.delete(`/api/admin/experiences/${id}`);
    await load();
};

const removeEducation = async (id) => {
    await api.delete(`/api/admin/educations/${id}`);
    await load();
};

onMounted(load);
</script>

<style scoped>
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

:deep(.timeline-editor .ql-formats button),
:deep(.timeline-editor .ql-formats .ql-picker-label) {
    border-radius: 0.45rem;
}

:deep(.timeline-editor .ql-formats button:hover),
:deep(.timeline-editor .ql-formats .ql-picker-label:hover) {
    background: rgb(226 232 240);
}

:deep(.timeline-editor .ql-container.ql-snow:focus-within) {
    border-color: rgb(14 165 233);
    box-shadow: 0 0 0 3px rgb(14 165 233 / 0.15);
}
</style>
