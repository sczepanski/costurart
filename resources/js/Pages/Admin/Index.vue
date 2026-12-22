<script setup>
import { Link } from '@inertiajs/vue3';
import { Package } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });
</script>

<template>
    <div>
        <h1 class="text-2xl font-semibold text-neutral-800">Dashboard</h1>
        <p class="mt-1 text-sm text-neutral-500">Gerencie o conteúdo do site.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                href="/admin/produtos"
                class="flex items-center gap-4 rounded-2xl border border-neutral-200 bg-white p-5 transition hover:border-primary-300 hover:shadow-sm"
            >
                <div class="flex size-11 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                    <Package :size="22" aria-hidden="true" />
                </div>
                <div>
                    <p class="font-semibold text-neutral-800">Produtos</p>
                    <p class="text-sm text-neutral-500">Modelos, imagens e tecidos</p>
                </div>
            </Link>
        </div>
    </div>
</template>
