<script setup>
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Eye, Search } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import ConfirmarBotao from '../../../Components/ConfirmarBotao.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    orcamentos: { type: Object, required: true },
    status: { type: String, default: '' },
    q: { type: String, default: '' },
    statusOpcoes: { type: Object, required: true },
});

const filtros = [
    { id: '', label: 'Todos' },
    ...Object.entries(props.statusOpcoes).map(([id, label]) => ({ id, label })),
];

const coresStatus = {
    novo: 'bg-blue-50 text-blue-700',
    em_contato: 'bg-amber-50 text-amber-700',
    fechado: 'bg-emerald-50 text-emerald-700',
    perdido: 'bg-red-50 text-red-700',
};

const busca = ref(props.q);
let timeoutBusca;

const filtrar = (params) => {
    router.get('/admin/orcamentos', params, { preserveState: true, preserveScroll: true, replace: true });
};

watch(busca, (valor) => {
    clearTimeout(timeoutBusca);
    timeoutBusca = setTimeout(() => {
        filtrar({ q: valor || undefined, status: props.status || undefined });
    }, 300);
});

const trocarStatus = (status) => {
    filtrar({ status: status || undefined, q: props.q || undefined });
};

const formatarData = (data) => new Date(data).toLocaleDateString('pt-BR', {
    day: '2-digit', month: '2-digit', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
});
</script>

<template>
    <div>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-neutral-800">Orçamentos</h1>
                <p class="mt-1 text-sm text-neutral-500">{{ orcamentos.total }} orçamento(s) recebido(s)</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-full sm:w-auto">
                    <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                    <input
                        v-model="busca"
                        type="search"
                        placeholder="Buscar por nome, WhatsApp ou e-mail..."
                        class="input-busca w-full sm:w-64"
                    >
                </div>
                <a href="/admin/orcamentos/exportar" class="btn-contorno whitespace-nowrap">
                    Exportar CSV
                </a>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            <button
                v-for="f in filtros"
                :key="f.id"
                type="button"
                class="cursor-pointer rounded-full px-3.5 py-1.5 text-sm font-medium transition-colors"
                :class="status === f.id
                    ? 'bg-primary-600 text-white'
                    : 'bg-white text-neutral-600 ring-1 ring-neutral-200 hover:bg-neutral-50'"
                @click="trocarStatus(f.id)"
            >
                {{ f.label }}
            </button>
        </div>

        <!-- Lista em cards (mobile) -->
        <div class="card mt-4 divide-y divide-neutral-100 md:hidden">
            <div v-for="orcamento in orcamentos.data" :key="orcamento.id" class="px-4 py-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-neutral-800">{{ orcamento.nome }}</p>
                        <p class="mt-0.5 text-xs text-neutral-400">{{ formatarData(orcamento.created_at) }}</p>
                    </div>
                    <span
                        class="badge shrink-0"
                        :class="coresStatus[orcamento.status] ?? 'bg-neutral-100 text-neutral-500'"
                    >
                        {{ statusOpcoes[orcamento.status] ?? orcamento.status }}
                    </span>
                </div>
                <p class="mt-1.5 text-sm text-neutral-600">
                    {{ orcamento.whatsapp }} · {{ orcamento.itens_count }} item(ns)
                </p>
                <div class="mt-3 flex items-center gap-2">
                    <a :href="`/admin/orcamentos/${orcamento.id}`" class="btn-contorno flex-1 justify-center">
                        <Eye :size="16" aria-hidden="true" />
                        Ver detalhes
                    </a>
                    <ConfirmarBotao :texto="'Excluir orçamento?'" @confirmar="router.delete(`/admin/orcamentos/${orcamento.id}`)" />
                </div>
            </div>
            <p v-if="!orcamentos.data.length" class="tabela-vazia">Nenhum orçamento encontrado.</p>
        </div>

        <div class="card mt-4 hidden overflow-x-auto md:block">
            <table class="w-full text-sm">
                <thead>
                    <tr class="tabela-cabecalho">
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">WhatsApp</th>
                        <th class="px-4 py-3">Itens</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Recebido em</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    <tr v-for="orcamento in orcamentos.data" :key="orcamento.id" class="transition-colors hover:bg-neutral-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-neutral-800">{{ orcamento.nome }}</p>
                            <p v-if="orcamento.email" class="text-xs text-neutral-400">{{ orcamento.email }}</p>
                        </td>
                        <td class="px-4 py-3 text-neutral-600">{{ orcamento.whatsapp }}</td>
                        <td class="px-4 py-3 text-neutral-600">{{ orcamento.itens_count }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="badge"
                                :class="coresStatus[orcamento.status] ?? 'bg-neutral-100 text-neutral-500'"
                            >
                                {{ statusOpcoes[orcamento.status] ?? orcamento.status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-neutral-600">{{ formatarData(orcamento.created_at) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a
                                    :href="`/admin/orcamentos/${orcamento.id}`"
                                    class="btn-icone"
                                    title="Ver detalhes"
                                >
                                    <Eye :size="17" aria-hidden="true" />
                                </a>
                                <ConfirmarBotao :texto="'Excluir orçamento?'" @confirmar="router.delete(`/admin/orcamentos/${orcamento.id}`)" />
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!orcamentos.data.length">
                        <td colspan="6" class="tabela-vazia">Nenhum orçamento encontrado.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="orcamentos.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
            <template v-for="(link, i) in orcamentos.links" :key="i">
                <a
                    v-if="link.url"
                    :href="link.url"
                    :class="link.active ? 'paginacao-ativo' : 'paginacao-link'"
                >
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === orcamentos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </a>
                <span v-else class="paginacao-off">
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === orcamentos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </div>
</template>
