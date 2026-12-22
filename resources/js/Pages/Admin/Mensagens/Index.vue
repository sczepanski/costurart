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
    expandida.value = expandida.value === id ? null : id;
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
            <div class="relative">
                <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                <input
                    v-model="busca"
                    type="search"
                    placeholder="Buscar por nome, WhatsApp, e-mail ou texto..."
                    class="w-72 rounded-xl border border-neutral-300 bg-white py-2.5 pl-9 pr-4 text-sm text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30"
                >
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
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
                                <p class="font-medium text-neutral-800">{{ mensagem.nome }}</p>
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
                                        class="cursor-pointer rounded-lg p-2 text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-600"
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
                        <td colspan="5" class="px-4 py-10 text-center text-neutral-400">Nenhuma mensagem recebida.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="mensagens.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
            <template v-for="(link, i) in mensagens.links" :key="i">
                <a
                    v-if="link.url"
                    :href="link.url"
                    class="flex items-center rounded-lg px-3 py-1.5 text-sm"
                    :class="link.active ? 'bg-primary-600 text-white' : 'text-neutral-600 transition-colors hover:bg-neutral-200'"
                >
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === mensagens.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </a>
                <span v-else class="flex items-center rounded-lg px-3 py-1.5 text-sm text-neutral-300">
                    <ChevronLeft v-if="i === 0" :size="16" aria-hidden="true" />
                    <ChevronRight v-else-if="i === mensagens.links.length - 1" :size="16" aria-hidden="true" />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </div>
</template>
