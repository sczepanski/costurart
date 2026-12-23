<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const inputClass = 'input py-3';

const submit = () => form.post('/admin/login');
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-primary-50 via-white to-neutral-100 px-6">
        <div class="card w-full max-w-sm p-8 shadow-lg shadow-primary-900/5">
            <div class="mb-8 flex flex-col items-center text-center">
                <img :src="'/apple-touch-icon.png'" alt="Costurart" class="mb-4 size-16 rounded-2xl shadow-md">
                <p class="font-pacifico text-3xl text-neutral-900">Costurart</p>
                <p class="mt-1 text-xs font-medium tracking-widest text-neutral-400 uppercase">Painel administrativo</p>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label for="email" class="label">E-mail</label>
                    <input id="email" v-model="form.email" type="email" required autocomplete="email" :class="inputClass" placeholder="admin@costurart.com">
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label for="password" class="label">Senha</label>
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
                    class="btn-primario w-full py-3"
                >
                    Entrar
                </button>
            </form>
        </div>

        <Link href="/" class="mt-6 inline-flex items-center gap-1.5 text-sm text-neutral-500 transition hover:text-primary-600">
            <ArrowLeft :size="15" aria-hidden="true" />
            Voltar ao site
        </Link>
    </div>
</template>
