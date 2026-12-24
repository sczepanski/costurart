<script setup>
import { router } from '@inertiajs/vue3';
import { ChevronDown, ChevronLeft, ChevronRight, Search } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import ConfirmarBotao from '../../../Components/ConfirmarBotao.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    mensagens: { type: Object, required: true },
    q: { type: String, default: '' },
});

const busca = ref(props.q);
const expandida = ref(null);
let timeoutBusca;

watch(busca, (valor) => {
    clearTimeout(timeoutBusca);
    timeoutBusca = setTimeout(() => {
        router.get('/admin/mensagens', { q: valor || undefined }, { preserveState: true, preserveScroll: true, replace: true });
    }, 300);
});

const toggle = (id) => {
    const mensagem = props.mensagens.data.find((m) => m.id === id);
    expandida.value = expandida.value === id ? null : id;

    if (expandida.value === id && mensagem && !mensagem.lida) {
        router.patch(`/admin/mensagens/${id}/lida`, {}, { preserveState: true, preserveScroll: true });
    }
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
                <h1 class="text-2xl font-semibold text-neutral-800">Mensagens de contato</h1>
                <p class="mt-1 text-sm text-neutral-500">{{ mensagens.total }} mensagem(ns) recebida(s)</p>
            </div>
            <div class="relative w-full sm:w-auto">
                <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                <input
                    v-model="busca"
                    type="search"
                    placeholder="Buscar por nome, WhatsApp, e-mail ou texto..."
                    class="input-busca w-full sm:w-72"
                >
            </div>
        </div>

        <!-- Lista em cards (mobile) -->
        <div class="card mt-6 divide-y divide-neutral-100 md:hidden">
            <div v-for="mensagem in mensagens.data" :key="mensagem.id">
                <button
                    type="button"
                    class="flex w-full items-start gap-3 px-4 py-3 text-left transition-colors hover:bg-neutral-50"
                    @click="toggle(mensagem.id)"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <p class="truncate font-medium" :class="mensagem.lida ? 'text-neutral-800' : 'text-neutral-900'">{{ mensagem.nome }}</p>
                            <span v-if="!mensagem.lida" class="badge shrink-0 bg-blue-50 text-blue-700">Nova</span>
                        </div>
                        <p class="mt-0.5 truncate text-sm text-neutral-500">{{ mensagem.mensagem }}</p>
                        <p class="mt-1 text-xs text-neutral-400">{{ formatarData(mensagem.created_at) }}</p>
                    </div>
                    <ChevronDown
                        :size="18"
                        aria-hidden="true"
                        class="mt-1 shrink-0 text-neutral-400 transition-transform"
                        :class="expandida === mensagem.id ? 'rotate-180' : ''"
                    />
                </button>
                <div v-if="expandida === mensagem.id" class="border-t border-neutral-100 bg-neutral-50 px-4 py-4">
                    <p class="whitespace-pre-line text-sm text-neutral-700">{{ mensagem.mensagem }}</p>
                    <p v-if="mensagem.whatsapp || mensagem.email" class="mt-3 text-xs text-neutral-500">
                        <span v-if="mensagem.whatsapp">WhatsApp: {{ mensagem.whatsapp }}</span>
                        <span v-if="mensagem.whatsapp && mensagem.email"> · </span>
                        <span v-if="mensagem.email">{{ mensagem.email }}</span>
                    </p>
                    <div class="mt-3 flex justify-end">
                        <ConfirmarBotao :texto="'Excluir mensagem?'" @confirmar="router.delete(`/admin/mensagens/${mensagem.id}`)" />
                    </div>
                </div>
            </div>
            <p v-if="!mensagens.data.length" class="tabela-vazia">Nenhuma mensagem recebida.</p>
        </div>

        <div class="card mt-6 hidden overflow-x-auto md:block">
            <table class="w-full text-sm">
                <thead>
                    <tr class="tabela-cabecalho">
                        <th class="px-4 py-3">Remetente</th>
                        <th class="px-4 py-3">WhatsApp</th>
                        <th class="px-4 py-3">Mensagem</th>
                        <th class="px-4 py-3">Recebida em</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    <template v-for="mensagem in mensagens.data" :key="mensagem.id">
                        <tr
                            class="cursor-pointer transition-colors hover:bg-neutral-50"
                            @click="toggle(mensagem.id)"
                        >
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <p class="font-medium" :class="mensagem.lida ? 'text-neutral-800' : 'text-neutral-900'">{{ mensagem.nome }}</p>
                                    <span v-if="!mensagem.lida" class="badge bg-blue-50 text-blue-700">Nova</span>
                                </div>
                                <p v-if="mensagem.email" class="text-xs text-neutral-400">{{ mensagem.email }}</p>
                            </td>
                            <td class="px-4 py-3 text-neutral-600">{{ mensagem.whatsapp }}</td>
                            <td class="max-w-xs px-4 py-3">
                                <p class="truncate text-neutral-600" :title="mensagem.mensagem">{{ mensagem.mensagem }}</p>
                            </td>
                            <td class="px-4 py-3 text-neutral-600">{{ formatarData(mensagem.created_at) }}</td>
                            <td class="px-4 py-3" @click.stop>
                                <div class="flex items-center justify-end gap-1">
                                    <button
                                        type="button"
                                        class="btn-icone"
                                        :class="{ 'text-neutral-600': expandida === mensagem.id }"
                                        :title="expandida === mensagem.id ? 'Recolher' : 'Expandir'"
                                        @click="toggle(mensagem.id)"
                                    >
                                        <ChevronDown
                                            :size="17"
                                            aria-hidden="true"
                                            class="transition-transform"
                                            :class="expandida === mensagem.id ? 'rotate-180' : ''"
                                        />
                                    </button>
                                    <ConfirmarBotao :texto="'Excluir mensagem?'" @confirmar="router.delete(`/admin/mensagens/${mensagem.id}`)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="expandida === mensagem.id">
                            <td colspan="5" class="bg-neutral-50 px-4 py-4">
                                <p class="whitespace-pre-line text-sm text-neutral-700">{{ mensagem.mensagem }}</p>
                            </td>
                        </tr>
                    </template>
                    <tr v-if="!mensagens.data.length">
                        <td colspan="5" class="tabela-vazia">Nenhuma mensagem recebida.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="mensagens.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
            <template v-for="(link, i) in mensagens.links" :key="i">
                <a
                    v-if="link.url"
                    :href="link.url"
                    :class="link.active ? 'paginacao-ativo' : 'paginacao-link'"
                >
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === mensagens.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </a>
                <span v-else class="paginacao-off">
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === mensagens.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </div>
</template>
