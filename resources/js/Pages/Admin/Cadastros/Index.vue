<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { Pencil, Plus } from 'lucide-vue-next';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import ConfirmarBotao from '../../../Components/ConfirmarBotao.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    tipo: { type: String, required: true },
    titulo: { type: String, required: true },
    singular: { type: String, required: true },
    itens: { type: Array, required: true },
});

const base = `/admin/cadastros/${props.tipo}`;
const page = usePage();
</script>

<template>
    <div>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-neutral-800">{{ titulo }}</h1>
                <p class="mt-1 text-sm text-neutral-500">{{ itens.length }} {{ singular }}(s) cadastrado(s)</p>
            </div>
            <Link
                :href="`${base}/novo`"
                class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary-700"
            >
                <Plus :size="18" aria-hidden="true" />
                Novo {{ singular }}
            </Link>
        </div>

        <p v-if="page.props.flash?.sucesso" class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ page.props.flash.sucesso }}
        </p>

        <div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3">Ordem</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    <tr v-for="item in itens" :key="item.id" class="transition-colors hover:bg-neutral-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-neutral-800">{{ item.nome }}</p>
                            <p v-if="item.detalhe" class="text-xs text-neutral-400">{{ item.detalhe }}</p>
                        </td>
                        <td class="px-4 py-3 text-neutral-600">{{ item.ordem }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                :class="item.ativo ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500'"
                            >
                                {{ item.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <Link
                                    :href="`${base}/${item.id}/editar`"
                                    class="rounded-lg p-2 text-neutral-500 transition-colors hover:bg-neutral-100 hover:text-primary-600"
                                    title="Editar"
                                >
                                    <Pencil :size="17" aria-hidden="true" />
                                </Link>
                                <ConfirmarBotao :texto="`Excluir ${singular}?`" @confirmar="router.delete(`${base}/${item.id}`)" />
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!itens.length">
                        <td colspan="4" class="px-4 py-10 text-center text-neutral-400">Nenhum {{ singular }} cadastrado.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
