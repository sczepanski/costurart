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
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-neutral-800">Produtos</h1>
                <p class="mt-1 text-sm text-neutral-500">{{ produtos.total }} produto(s) cadastrado(s)</p>
            </div>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <div class="relative w-full sm:w-auto">
                    <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                    <input
                        v-model="busca"
                        type="search"
                        placeholder="Buscar por nome, slug ou código..."
                        class="input-busca w-full sm:w-64"
                    >
                </div>
                <a
                    href="/admin/produtos/create"
                    class="btn-primario"
                >
                    <Plus :size="18" aria-hidden="true" />
                    Novo produto
                </a>
            </div>
        </div>

        <!-- Lista em cards (mobile) -->
        <div class="card mt-6 divide-y divide-neutral-100 md:hidden">
            <div v-for="produto in produtos.data" :key="produto.id" class="px-4 py-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-neutral-800">{{ produto.nome }}</p>
                        <p class="truncate text-xs text-neutral-400">{{ produto.slug }}<template v-if="produto.codigo"> · {{ produto.codigo }}</template></p>
                    </div>
                    <span
                        class="badge shrink-0"
                        :class="produto.ativo ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500'"
                    >
                        {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
                <p class="mt-1.5 text-sm text-neutral-600">
                    {{ produto.categoria?.nome }} · {{ produto.imagens_count }} imagem(ns) · ordem {{ produto.ordem }}
                </p>
                <div class="mt-3 flex items-center gap-2">
                    <a :href="`/admin/produtos/${produto.id}/edit`" class="btn-contorno flex-1 justify-center">
                        <Pencil :size="16" aria-hidden="true" />
                        Editar
                    </a>
                    <button
                        type="button"
                        class="btn-icone-perigo"
                        :class="{ 'bg-red-50 text-red-600': excluindo === produto.id }"
                        :title="excluindo === produto.id ? 'Clique para confirmar' : 'Excluir'"
                        @click="confirmarExclusao(produto)"
                    >
                        <Trash2 :size="17" aria-hidden="true" />
                    </button>
                </div>
            </div>
            <p v-if="!produtos.data.length" class="tabela-vazia">Nenhum produto cadastrado.</p>
        </div>

        <div class="card mt-6 hidden overflow-x-auto md:block">
            <table class="w-full text-sm">
                <thead>
                    <tr class="tabela-cabecalho">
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
                                class="badge"
                                :class="produto.ativo ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500'"
                            >
                                {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a
                                    :href="`/admin/produtos/${produto.id}/edit`"
                                    class="btn-icone"
                                    title="Editar"
                                >
                                    <Pencil :size="17" aria-hidden="true" />
                                </a>
                                <button
                                    type="button"
                                    class="btn-icone-perigo"
                                    :class="{ 'bg-red-50 text-red-600': excluindo === produto.id }"
                                    :title="excluindo === produto.id ? 'Clique para confirmar' : 'Excluir'"
                                    @click="confirmarExclusao(produto)"
                                >
                                    <Trash2 :size="17" aria-hidden="true" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!produtos.data.length">
                        <td colspan="6" class="tabela-vazia">Nenhum produto cadastrado.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="produtos.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
            <template v-for="(link, i) in produtos.links" :key="i">
                <a
                    v-if="link.url"
                    :href="link.url"
                    :class="link.active ? 'paginacao-ativo' : 'paginacao-link'"
                >
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === produtos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </a>
                <span v-else class="paginacao-off">
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === produtos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </div>
</template>
