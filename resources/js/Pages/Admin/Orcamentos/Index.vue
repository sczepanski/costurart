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
            <div class="relative">
                <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                <input
                    v-model="busca"
                    type="search"
                    placeholder="Buscar por nome, WhatsApp ou e-mail..."
                    class="w-64 rounded-xl border border-neutral-300 bg-white py-2.5 pl-9 pr-4 text-sm text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30"
                >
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

        <div class="mt-4 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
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
                                class="rounded-full px-2.5 py-0.5 text-xs font-medium"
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
                                    class="rounded-lg p-2 text-neutral-500 transition-colors hover:bg-neutral-100 hover:text-primary-600"
                                    title="Ver detalhes"
                                >
                                    <Eye :size="17" aria-hidden="true" />
                                </a>
                                <ConfirmarBotao :texto="'Excluir orçamento?'" @confirmar="router.delete(`/admin/orcamentos/${orcamento.id}`)" />
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!orcamentos.data.length">
                        <td colspan="6" class="px-4 py-10 text-center text-neutral-400">Nenhum orçamento encontrado.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="orcamentos.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
            <template v-for="(link, i) in orcamentos.links" :key="i">
                <a
                    v-if="link.url"
                    :href="link.url"
                    class="flex items-center rounded-lg px-3 py-1.5 text-sm"
                    :class="link.active ? 'bg-primary-600 text-white' : 'text-neutral-600 transition-colors hover:bg-neutral-200'"
                >
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === orcamentos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </a>
                <span v-else class="flex items-center rounded-lg px-3 py-1.5 text-sm text-neutral-300">
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === orcamentos.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </div>
</template>
