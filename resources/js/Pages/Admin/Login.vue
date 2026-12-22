<script setup>
import { useForm } from '@inertiajs/vue3';
import { Store } from 'lucide-vue-next';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const inputClass = 'w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30';

const submit = () => form.post('/admin/login');
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-neutral-100 px-6">
        <div class="w-full max-w-sm rounded-2xl border border-neutral-200 bg-white p-8 shadow-sm">
            <div class="mb-6 flex items-center gap-2">
                <Store :size="22" class="text-primary-600" aria-hidden="true" />
                <h1 class="text-xl font-semibold text-neutral-800">Costurart Admin</h1>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-700">E-mail</label>
                    <input id="email" v-model="form.email" type="email" required autocomplete="email" :class="inputClass" placeholder="admin@costurart.com">
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-700">Senha</label>
                    <input id="password" v-model="form.password" type="password" required autocomplete="current-password" :class="inputClass" placeholder="••••••••">
                    <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                </div>

                <label class="flex items-center gap-2 text-sm text-neutral-600">
                    <input v-model="form.remember" type="checkbox" class="rounded border-neutral-300 text-primary-600 focus:ring-primary-600/30">
                    Lembrar de mim
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full cursor-pointer rounded-xl bg-primary-600 px-4 py-3 font-semibold text-white transition hover:bg-primary-700 disabled:opacity-60"
                >
                    Entrar
                </button>
            </form>
        </div>
    </div>
</template>
