<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight, BellRing, ClipboardList, Mail, Package, Tags } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    resumo: { type: Object, required: true },
    ultimosOrcamentos: { type: Array, default: () => [] },
    ultimasMensagens: { type: Array, default: () => [] },
    statusOpcoes: { type: Object, required: true },
});

const r = props.resumo;

const cartoes = [
    {
        to: '/admin/produtos',
        icon: Package,
        titulo: 'Produtos',
        valor: r.produtos,
        unidade: 'cadastrado(s)',
        chip: 'bg-primary-50 text-primary-600',
        stats: [
            { label: 'Ativos', valor: r.produtosAtivos, cor: 'text-emerald-600' },
            { label: 'Inativos', valor: r.produtosInativos, cor: 'text-neutral-500' },
        ],
    },
    {
        to: '/admin/orcamentos',
        icon: ClipboardList,
        titulo: 'Orçamentos',
        valor: r.orcamentos,
        unidade: 'recebido(s)',
        chip: 'bg-amber-50 text-amber-600',
        stats: [
            { label: 'Novos', valor: r.orcamentosNovos, cor: 'text-blue-600' },
            { label: 'Em contato', valor: r.orcamentosEmContato, cor: 'text-amber-600' },
            { label: 'Fechados', valor: r.orcamentosFechados, cor: 'text-emerald-600' },
        ],
    },
    {
        to: '/admin/mensagens',
        icon: Mail,
        titulo: 'Mensagens',
        valor: r.mensagens,
        unidade: 'recebida(s)',
        chip: 'bg-cyan-50 text-cyan-600',
        stats: [
            { label: 'Últimos 7 dias', valor: r.mensagensSemana, cor: 'text-cyan-600' },
        ],
    },
    {
        to: '/admin/cadastros/categorias',
        icon: Tags,
        titulo: 'Cadastros',
        valor: r.categorias + r.tecidos + r.cores + r.ambientes,
        unidade: 'itens no total',
        chip: 'bg-emerald-50 text-emerald-600',
        stats: [
            { label: 'Categorias', valor: r.categorias },
            { label: 'Tecidos', valor: r.tecidos },
            { label: 'Cores', valor: r.cores },
            { label: 'Ambientes', valor: r.ambientes },
        ],
    },
];

const coresStatus = {
    novo: 'bg-blue-50 text-blue-700',
    em_contato: 'bg-amber-50 text-amber-700',
    fechado: 'bg-emerald-50 text-emerald-700',
    perdido: 'bg-red-50 text-red-700',
};

const formatarData = (data) => new Date(data).toLocaleDateString('pt-BR', {
    day: '2-digit', month: '2-digit',
    hour: '2-digit', minute: '2-digit',
});

const pendencias = computed(() => {
    const partes = [];
    if (r.orcamentosNovos > 0) partes.push({ texto: `${r.orcamentosNovos} orçamento(s) novo(s)`, to: '/admin/orcamentos?status=novo' });
    if (r.mensagensNaoLidas > 0) partes.push({ texto: `${r.mensagensNaoLidas} mensagem(ns) não lida(s)`, to: '/admin/mensagens' });
    return partes;
});
</script>

<template>
    <div>
        <h1 class="text-2xl font-semibold text-neutral-800">Dashboard</h1>
        <p class="mt-1 text-sm text-neutral-500">Visão geral do atendimento e do catálogo.</p>

        <!-- Alerta de pendências -->
        <div
            v-if="pendencias.length"
            class="card mt-6 flex flex-wrap items-center gap-x-4 gap-y-3 border-amber-200 bg-amber-50 px-5 py-4"
        >
            <div class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                    <BellRing :size="20" aria-hidden="true" />
                </span>
                <p class="text-sm text-amber-900">
                    <template v-for="(parte, i) in pendencias" :key="parte.to">
                        <span v-if="i > 0"> e </span>{{ parte.texto }}
                    </template>
                    aguardando atendimento.
                </p>
            </div>
            <div class="ml-auto flex flex-wrap gap-2">
                <Link
                    v-for="parte in pendencias"
                    :key="parte.to"
                    :href="parte.to"
                    class="btn-mini-neutro"
                >
                    Ver {{ parte.texto.includes('orçamento') ? 'orçamentos' : 'mensagens' }}
                </Link>
            </div>
        </div>

        <!-- Cards de resumo -->
        <div class="mt-6 grid gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-4">
            <Link
                v-for="cartao in cartoes"
                :key="cartao.to"
                :href="cartao.to"
                class="card group p-4 transition hover:border-primary-300 hover:shadow-md sm:p-5"
            >
                <div class="flex items-center gap-3 sm:block">
                    <div class="flex items-center gap-3 sm:mb-4 sm:flex sm:items-start sm:justify-between">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl sm:size-11" :class="cartao.chip">
                            <component :is="cartao.icon" :size="22" class="size-5 sm:size-[22px]" aria-hidden="true" />
                        </div>
                        <ArrowRight :size="18" class="hidden text-neutral-300 transition group-hover:translate-x-0.5 group-hover:text-primary-500 sm:block" aria-hidden="true" />
                    </div>

                    <div class="min-w-0 flex-1 sm:mt-4">
                        <p class="text-2xl font-bold text-neutral-800 sm:text-3xl">{{ cartao.valor }}</p>
                        <p class="text-xs font-medium text-neutral-500 sm:text-sm">{{ cartao.titulo }} · {{ cartao.unidade }}</p>
                    </div>
                </div>

                <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 border-t border-neutral-100 pt-2 sm:mt-3 sm:gap-x-4 sm:pt-3">
                    <span v-for="stat in cartao.stats" :key="stat.label" class="text-[11px] text-neutral-500 sm:text-xs">
                        <strong :class="stat.cor ?? 'text-neutral-700'" class="font-semibold">{{ stat.valor }}</strong>
                        {{ stat.label }}
                    </span>
                </div>
            </Link>
        </div>

        <!-- Atividade recente -->
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-neutral-100 px-5 py-3.5">
                    <h2 class="text-sm font-semibold text-neutral-800">Últimos orçamentos</h2>
                    <Link href="/admin/orcamentos" class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-700">
                        Ver todos
                    </Link>
                </div>
                <ul class="divide-y divide-neutral-100">
                    <li v-for="orcamento in ultimosOrcamentos" :key="orcamento.id">
                        <Link
                            :href="`/admin/orcamentos/${orcamento.id}`"
                            class="flex items-center justify-between gap-3 px-5 py-3 transition-colors hover:bg-neutral-50"
                        >
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-neutral-800">{{ orcamento.nome }}</p>
                                <p class="text-xs text-neutral-400">{{ formatarData(orcamento.created_at) }}</p>
                            </div>
                            <span
                                class="badge shrink-0"
                                :class="coresStatus[orcamento.status] ?? 'bg-neutral-100 text-neutral-500'"
                            >
                                {{ statusOpcoes[orcamento.status] ?? orcamento.status }}
                            </span>
                        </Link>
                    </li>
                    <li v-if="!ultimosOrcamentos.length" class="px-5 py-8 text-center text-sm text-neutral-400">
                        Nenhum orçamento recebido ainda.
                    </li>
                </ul>
            </div>

            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-neutral-100 px-5 py-3.5">
                    <h2 class="text-sm font-semibold text-neutral-800">Últimas mensagens</h2>
                    <Link href="/admin/mensagens" class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-700">
                        Ver todas
                    </Link>
                </div>
                <ul class="divide-y divide-neutral-100">
                    <li v-for="mensagem in ultimasMensagens" :key="mensagem.id">
                        <Link
                            href="/admin/mensagens"
                            class="flex items-center justify-between gap-3 px-5 py-3 transition-colors hover:bg-neutral-50"
                        >
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span v-if="!mensagem.lida_em" class="size-2 shrink-0 rounded-full bg-blue-500" aria-label="Não lida" />
                                    <p class="truncate text-sm font-medium text-neutral-800">{{ mensagem.nome }}</p>
                                </div>
                                <p class="text-xs text-neutral-400">{{ formatarData(mensagem.created_at) }}</p>
                            </div>
                            <ArrowRight :size="16" class="shrink-0 text-neutral-300" aria-hidden="true" />
                        </Link>
                    </li>
                    <li v-if="!ultimasMensagens.length" class="px-5 py-8 text-center text-sm text-neutral-400">
                        Nenhuma mensagem recebida ainda.
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
