<script setup>
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { Pencil, Plus, Search } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import ConfirmarBotao from '../../../Components/ConfirmarBotao.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    tipo: { type: String, required: true },
    titulo: { type: String, required: true },
    singular: { type: String, required: true },
    itens: { type: Array, required: true },
    q: { type: String, default: '' },
});

const base = `/admin/cadastros/${props.tipo}`;

const busca = ref(props.q);
let timeoutBusca;

watch(busca, (valor) => {
    clearTimeout(timeoutBusca);
    timeoutBusca = setTimeout(() => {
        router.get(base, { q: valor || undefined }, { preserveState: true, preserveScroll: true, replace: true });
    }, 300);
});
</script>

<template>
    <div>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-neutral-800">{{ titulo }}</h1>
                <p class="mt-1 text-sm text-neutral-500">{{ itens.length }} {{ singular }}(s) cadastrado(s)</p>
            </div>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <div class="relative w-full sm:w-auto">
                    <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                    <input
                        v-model="busca"
                        type="search"
                        :placeholder="`Buscar ${singular}...`"
                        class="input-busca w-full sm:w-56"
                    >
                </div>
                <Link
                    :href="`${base}/novo`"
                    class="btn-primario"
                >
                    <Plus :size="18" aria-hidden="true" />
                    Novo {{ singular }}
                </Link>
            </div>
        </div>

        <!-- Lista em cards (mobile) -->
        <div class="card mt-6 divide-y divide-neutral-100 md:hidden">
            <div v-for="item in itens" :key="item.id" class="px-4 py-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-neutral-800">{{ item.nome }}</p>
                        <p v-if="item.detalhe" class="truncate text-xs text-neutral-400">{{ item.detalhe }}</p>
                    </div>
                    <span
                        class="badge shrink-0"
                        :class="item.ativo ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500'"
                    >
                        {{ item.ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
                <p class="mt-1.5 text-sm text-neutral-600">Ordem {{ item.ordem }}</p>
                <div class="mt-3 flex items-center gap-2">
                    <Link :href="`${base}/${item.id}/editar`" class="btn-contorno flex-1 justify-center">
                        <Pencil :size="16" aria-hidden="true" />
                        Editar
                    </Link>
                    <ConfirmarBotao :texto="`Excluir ${singular}?`" @confirmar="router.delete(`${base}/${item.id}`)" />
                </div>
            </div>
            <p v-if="!itens.length" class="tabela-vazia">Nenhum {{ singular }} cadastrado.</p>
        </div>

        <div class="card mt-6 hidden overflow-x-auto md:block">
            <table class="w-full text-sm">
                <thead>
                    <tr class="tabela-cabecalho">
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
                                class="badge"
                                :class="item.ativo ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500'"
                            >
                                {{ item.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <Link
                                    :href="`${base}/${item.id}/editar`"
                                    class="btn-icone"
                                    title="Editar"
                                >
                                    <Pencil :size="17" aria-hidden="true" />
                                </Link>
                                <ConfirmarBotao :texto="`Excluir ${singular}?`" @confirmar="router.delete(`${base}/${item.id}`)" />
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!itens.length">
                        <td colspan="4" class="tabela-vazia">Nenhum {{ singular }} cadastrado.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
