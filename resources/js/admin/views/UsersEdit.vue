<template>
    <section class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Access Control</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Admin Users</h2>
            <p class="mt-2 text-sm text-slate-600">Create login accounts for the admin panel without using seeders.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-5">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6 xl:col-span-2">
                <h3 class="text-lg font-semibold text-slate-900">Create User</h3>
                <form class="mt-4 space-y-3" @submit.prevent="createUser">
                    <input v-model="form.name" class="ios-input w-full" placeholder="Full name">
                    <input v-model="form.email" type="email" class="ios-input w-full" placeholder="Email">
                    <input v-model="form.password" type="password" class="ios-input w-full" placeholder="Password (min 8 chars)">
                    <input v-model="form.password_confirmation" type="password" class="ios-input w-full" placeholder="Confirm password">

                    <p v-if="errorMessage" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
                        {{ errorMessage }}
                    </p>
                    <p v-if="successMessage" class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                        {{ successMessage }}
                    </p>

                    <button type="submit" :disabled="saving" class="ios-btn-primary w-full">
                        {{ saving ? 'Creating...' : 'Create User' }}
                    </button>
                </form>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6 xl:col-span-3">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="text-lg font-semibold text-slate-900">User Accounts</h3>
                    <button type="button" class="ios-btn-secondary" @click="load">Refresh</button>
                </div>

                <div v-if="users.length" class="space-y-3">
                    <div
                        v-for="user in users"
                        :key="user.id"
                        class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 md:flex-row md:items-center md:justify-between"
                    >
                        <div class="min-w-0">
                            <p class="truncate text-base font-semibold text-slate-900">{{ user.name }}</p>
                            <p class="truncate text-sm text-slate-600">{{ user.email }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.12em] text-slate-500">
                                Created {{ formatDate(user.created_at) }}
                            </p>
                        </div>

                        <button
                            type="button"
                            class="ios-btn-danger"
                            @click="removeUser(user)"
                        >
                            Delete
                        </button>
                    </div>
                </div>
                <p v-else class="text-sm text-slate-500">No users found.</p>
            </article>
        </div>
    </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '../api';

const users = ref([]);
const saving = ref(false);
const errorMessage = ref('');
const successMessage = ref('');

const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function resetForm() {
    form.value = {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    };
}

function extractErrorMessage(error) {
    const data = error?.response?.data;
    if (data?.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && data.errors[firstKey]?.length) {
            return data.errors[firstKey][0];
        }
    }
    return data?.message || 'Something went wrong.';
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? value : date.toLocaleString();
}

async function load() {
    const { data } = await api.get('/api/admin/users');
    users.value = data;
}

async function createUser() {
    saving.value = true;
    errorMessage.value = '';
    successMessage.value = '';

    try {
        await api.post('/api/admin/users', form.value);
        successMessage.value = 'User created successfully.';
        resetForm();
        await load();
    } catch (error) {
        errorMessage.value = extractErrorMessage(error);
    } finally {
        saving.value = false;
    }
}

async function removeUser(user) {
    errorMessage.value = '';
    successMessage.value = '';
    const confirmed = window.confirm(`Delete user "${user.name}"?`);
    if (!confirmed) return;

    try {
        await api.delete(`/api/admin/users/${user.id}`);
        successMessage.value = 'User deleted successfully.';
        await load();
    } catch (error) {
        errorMessage.value = extractErrorMessage(error);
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
    padding: 0.45rem 0.8rem;
    font-size: 0.8rem;
    font-weight: 700;
    color: rgb(190 24 93);
}
</style>

