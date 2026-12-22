<script setup>
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import ConfirmarBotao from '../../../Components/ConfirmarBotao.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    orcamento: { type: Object, required: true },
    statusOpcoes: { type: Object, required: true },
});

const status = ref(props.orcamento.status);
const salvando = ref(false);

const salvarStatus = () => {
    if (status.value === props.orcamento.status) return;
    salvando.value = true;
    router.patch(`/admin/orcamentos/${props.orcamento.id}`, { status: status.value }, {
        preserveScroll: true,
        onFinish: () => salvando.value = false,
    });
};

const formatarData = (data) => new Date(data).toLocaleDateString('pt-BR', {
    day: '2-digit', month: '2-digit', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
});

const formatarMedida = (item) => {
    if (!item.altura || !item.largura) return '—';
    const m2 = (Number(item.altura) * Number(item.largura) / 10000).toFixed(2).replace('.', ',');
    return `${item.altura} × ${item.largura} cm (≈ ${m2} m²)`;
};

const detalheItem = (item) => [
    item.ambiente,
    item.modelo,
    item.tecido,
    item.cor,
].filter(Boolean).join(' · ');
</script>

<template>
    <div>
        <a
            href="/admin/orcamentos"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-neutral-500 transition-colors hover:text-primary-600"
        >
            <ArrowLeft :size="16" aria-hidden="true" />
            Voltar para orçamentos
        </a>

        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-neutral-800">{{ orcamento.nome }}</h1>
                <p class="mt-1 text-sm text-neutral-500">Recebido em {{ formatarData(orcamento.created_at) }}</p>
            </div>
            <div class="flex items-center gap-2">
                <select
                    v-model="status"
                    class="rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm text-neutral-900 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30"
                    :disabled="salvando"
                    @change="salvarStatus"
                >
                    <option v-for="(label, value) in statusOpcoes" :key="value" :value="value">{{ label }}</option>
                </select>
                <ConfirmarBotao texto="Excluir orçamento?" @confirmar="router.delete(`/admin/orcamentos/${orcamento.id}`)" />
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <!-- Dados do cliente -->
            <div class="rounded-2xl border border-neutral-200 bg-white p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-neutral-500">Cliente</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-neutral-400">Nome</dt>
                        <dd class="font-medium text-neutral-800">{{ orcamento.nome }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-400">WhatsApp</dt>
                        <dd class="font-medium text-neutral-800">{{ orcamento.whatsapp }}</dd>
                    </div>
                    <div v-if="orcamento.email">
                        <dt class="text-neutral-400">E-mail</dt>
                        <dd class="font-medium text-neutral-800">{{ orcamento.email }}</dd>
                    </div>
                    <div v-if="orcamento.instalacao">
                        <dt class="text-neutral-400">Instalação</dt>
                        <dd class="font-medium text-neutral-800">{{ orcamento.instalacao }}</dd>
                    </div>
                    <div v-if="orcamento.prazo">
                        <dt class="text-neutral-400">Prazo desejado</dt>
                        <dd class="font-medium text-neutral-800">{{ orcamento.prazo }}</dd>
                    </div>
                    <div v-if="orcamento.endereco">
                        <dt class="text-neutral-400">Endereço/CEP</dt>
                        <dd class="font-medium text-neutral-800">{{ orcamento.endereco }}</dd>
                    </div>
                </dl>

                <template v-if="orcamento.observacoes">
                    <h3 class="mt-5 text-sm font-semibold uppercase tracking-wide text-neutral-500">Observações</h3>
                    <p class="mt-2 whitespace-pre-line text-sm text-neutral-700">{{ orcamento.observacoes }}</p>
                </template>
            </div>

            <!-- Itens -->
            <div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white lg:col-span-2">
                <div class="border-b border-neutral-200 bg-neutral-50 px-6 py-3">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-neutral-500">
                        Itens ({{ orcamento.itens.length }})
                    </h2>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-neutral-200 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                            <th class="px-6 py-3">Tipo</th>
                            <th class="px-6 py-3">Medidas</th>
                            <th class="px-6 py-3">Detalhes</th>
                            <th class="px-6 py-3">Qtd.</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        <tr v-for="item in orcamento.itens" :key="item.id">
                            <td class="px-6 py-3 font-medium text-neutral-800">{{ item.tipo ?? '—' }}</td>
                            <td class="px-6 py-3 text-neutral-600">{{ formatarMedida(item) }}</td>
                            <td class="px-6 py-3 text-neutral-600">{{ detalheItem(item) || '—' }}</td>
                            <td class="px-6 py-3 text-neutral-600">{{ item.quantidade }}</td>
                        </tr>
                        <tr v-if="!orcamento.itens.length">
                            <td colspan="4" class="px-6 py-8 text-center text-neutral-400">Nenhum item informado.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
