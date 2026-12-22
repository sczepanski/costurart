<script setup>
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    produtos: { type: Object, required: true },
    q: { type: String, default: '' },
});

const busca = ref(props.q);
let timeoutBusca;

watch(busca, (valor) => {
    clearTimeout(timeoutBusca);
    timeoutBusca = setTimeout(() => {
        router.get('/admin/produtos', { q: valor || undefined }, { preserveState: true, preserveScroll: true, replace: true });
    }, 300);
});

const excluindo = ref(null);

const confirmarExclusao = (produto) => {
    if (excluindo.value === produto.id) {
        excluindo.value = null;
        router.delete(`/admin/produtos/${produto.id}`);
        return;
    }
    excluindo.value = produto.id;
    setTimeout(() => excluindo.value = null, 3000);
};
</script>

<template>
    <div>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-neutral-800">Produtos</h1>
                <p class="mt-1 text-sm text-neutral-500">{{ produtos.total }} produto(s) cadastrado(s)</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                    <input
                        v-model="busca"
                        type="search"
                        placeholder="Buscar por nome, slug ou código..."
                        class="w-64 rounded-xl border border-neutral-300 bg-white py-2.5 pl-9 pr-4 text-sm text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30"
                    >
                </div>
                <a
                    href="/admin/produtos/create"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-700"
                >
                    <Plus :size="18" aria-hidden="true" />
                    Novo produto
                </a>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3">Categoria</th>
                        <th class="px-4 py-3">Ordem</th>
                        <th class="px-4 py-3">Imagens</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    <tr v-for="produto in produtos.data" :key="produto.id" class="transition-colors hover:bg-neutral-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-neutral-800">{{ produto.nome }}</p>
                            <p class="text-xs text-neutral-400">{{ produto.slug }}<template v-if="produto.codigo"> · {{ produto.codigo }}</template></p>
                        </td>
                        <td class="px-4 py-3 text-neutral-600">{{ produto.categoria?.nome }}</td>
                        <td class="px-4 py-3 text-neutral-600">{{ produto.ordem }}</td>
                        <td class="px-4 py-3 text-neutral-600">{{ produto.imagens_count }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                :class="produto.ativo ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500'"
                            >
                                {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a
                                    :href="`/admin/produtos/${produto.id}/edit`"
                                    class="rounded-lg p-2 text-neutral-500 transition hover:bg-neutral-100 hover:text-primary-600"
                                    title="Editar"
                                >
                                    <Pencil :size="17" aria-hidden="true" />
                                </a>
                                <button
                                    type="button"
                                    class="cursor-pointer rounded-lg p-2 transition"
                                    :class="excluindo === produto.id
                                        ? 'bg-red-50 text-red-600'
                                        : 'text-neutral-500 hover:bg-neutral-100 hover:text-red-600'"
                                    :title="excluindo === produto.id ? 'Clique para confirmar' : 'Excluir'"
                                    @click="confirmarExclusao(produto)"
                                >
                                    <Trash2 :size="17" aria-hidden="true" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!produtos.data.length">
                        <td colspan="6" class="px-4 py-10 text-center text-neutral-400">Nenhum produto cadastrado.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="produtos.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
            <template v-for="(link, i) in produtos.links" :key="i">
                <a
                    v-if="link.url"
                    :href="link.url"
                    class="flex items-center rounded-lg px-3 py-1.5 text-sm"
                    :class="link.active ? 'bg-primary-600 text-white' : 'text-neutral-600 transition-colors hover:bg-neutral-200'"
                >
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === produtos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </a>
                <span v-else class="flex items-center rounded-lg px-3 py-1.5 text-sm text-neutral-300">
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === produtos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </div>
</template>
