<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, MoveHorizontal, Search, X } from 'lucide-vue-next';

import SiteLayout from '../Layouts/SiteLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import HeroBanner from '../Components/HeroBanner.vue';
import BaseButton from '../Components/BaseButton.vue';
import { useContact } from '../composables/useContact.js';

defineOptions({
    layout: SiteLayout,
});

const props = defineProps({
    produtos: {
        type: Array,
        default: () => [],
    },
});

const { whatsappUrl } = useContact();

const categoriaAtiva = ref('todas');
const ambienteAtivo = ref('todos');
const busca = ref('');

const categorias = computed(() => {
    const mapa = new Map();
    props.produtos.forEach((p) => mapa.set(p.categoriaSlug, p.categoria));
    return [...mapa.entries()].map(([slug, nome]) => ({ slug, nome }));
});

const ambientes = computed(() => {
    const set = new Set();
    props.produtos.forEach((p) => p.ambientes.forEach((a) => set.add(a)));
    return [...set].sort((a, b) => a.localeCompare(b, 'pt-BR'));
});

const filtrados = computed(() => {
    const termo = busca.value.trim().toLowerCase();
    return props.produtos.filter((p) => {
        if (categoriaAtiva.value !== 'todas' && p.categoriaSlug !== categoriaAtiva.value) return false;
        if (ambienteAtivo.value !== 'todos' && !p.ambientes.includes(ambienteAtivo.value)) return false;
        if (termo && !`${p.nome} ${p.titulo} ${p.categoria}`.toLowerCase().includes(termo)) return false;
        return true;
    });
});

const selecionado = ref(null);
const fotoAtual = ref(0);
const produtoAtual = ref(-1);

const abrirProduto = (produto) => {
    produtoAtual.value = filtrados.value.findIndex((p) => p.id === produto.id);
    fotoAtual.value = 0;
    selecionado.value = produto;
};

const fechar = () => {
    selecionado.value = null;
    produtoAtual.value = -1;
};

const irParaProduto = (direcao) => {
    const lista = filtrados.value;
    if (!lista.length) return;
    produtoAtual.value = (produtoAtual.value + direcao + lista.length) % lista.length;
    selecionado.value = lista[produtoAtual.value];
    fotoAtual.value = 0;
};

const irParaFoto = (direcao) => {
    const total = selecionado.value?.imagens.length ?? 0;
    if (total <= 1) return;
    fotoAtual.value = (fotoAtual.value + direcao + total) % total;
};

// Swipe horizontal no card troca de produto (mobile)
let inicioToqueX = null;

const touchstartProduto = (evento) => {
    inicioToqueX = evento.touches[0].clientX;
};

const touchendProduto = (evento) => {
    if (inicioToqueX === null) return;
    const delta = evento.changedTouches[0].clientX - inicioToqueX;
    inicioToqueX = null;
    if (filtrados.value.length <= 1 || Math.abs(delta) < 60) return;
    irParaProduto(delta < 0 ? 1 : -1);
};

const fotoExibida = computed(() => selecionado.value?.imagens[fotoAtual.value]);

const mensagemOrcamento = computed(() =>
    selecionado.value
        ? `Olá! Vi o modelo "${selecionado.value.titulo}" no site e quero um orçamento.`
        : null
);

const aoTeclar = (evento) => {
    if (!selecionado.value) return;
    if (evento.key === 'Escape') fechar();
    if (evento.key === 'ArrowLeft') irParaFoto(-1);
    if (evento.key === 'ArrowRight') irParaFoto(1);
};

watch(selecionado, (valor) => {
    document.body.style.overflow = valor ? 'hidden' : '';
});

onBeforeUnmount(() => {
    document.body.style.overflow = '';
    window.removeEventListener('keydown', aoTeclar);
});

// Registra o listener só quando o modal está aberto
watch(selecionado, (valor) => {
    if (valor) window.addEventListener('keydown', aoTeclar);
    else window.removeEventListener('keydown', aoTeclar);
});
</script>

<template>
    <div>
        <SeoHead
            title="Galeria — Costurart"
            description="Mostruário de modelos de cortinas, persianas e acessórios feitos sob medida. Veja as fotos e solicite seu orçamento pelo WhatsApp."
            path="/galeria"
        />
        <HeroBanner
            title="Mostruário."
            subtitle="Explore nossos modelos de cortinas, persianas e acessórios feitos sob medida."
            image="/images/hero-banner.webp"
            button-text="Ver modelos"
            button-link="#mostruario"
        />

        <section id="mostruario" class="mx-auto max-w-7xl px-6 py-14">
            <!-- Filtros -->
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        class="rounded-full border px-4 py-1.5 text-sm font-medium transition-colors"
                        :class="categoriaAtiva === 'todas'
                            ? 'border-primary-600 bg-primary-600 text-white'
                            : 'border-neutral-300 text-neutral-600 hover:border-primary-400'"
                        @click="categoriaAtiva = 'todas'"
                    >
                        Todos
                    </button>
                    <button
                        v-for="cat in categorias"
                        :key="cat.slug"
                        type="button"
                        class="rounded-full border px-4 py-1.5 text-sm font-medium transition-colors"
                        :class="categoriaAtiva === cat.slug
                            ? 'border-primary-600 bg-primary-600 text-white'
                            : 'border-neutral-300 text-neutral-600 hover:border-primary-400'"
                        @click="categoriaAtiva = cat.slug"
                    >
                        {{ cat.nome }}
                    </button>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative">
                        <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400" aria-hidden="true" />
                        <input
                            v-model="busca"
                            type="search"
                            placeholder="Buscar modelo..."
                            class="w-full rounded-full border border-neutral-300 bg-white py-2 pl-9 pr-4 text-sm text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30 sm:w-56"
                        />
                    </div>
                    <select
                        v-model="ambienteAtivo"
                        class="rounded-full border border-neutral-300 bg-white px-4 py-2 text-sm text-neutral-700 transition-colors focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30"
                        aria-label="Filtrar por ambiente"
                    >
                        <option value="todos">Todos os ambientes</option>
                        <option v-for="amb in ambientes" :key="amb" :value="amb">
                            {{ amb }}
                        </option>
                    </select>
                </div>
            </div>

            <p class="mt-6 text-sm text-neutral-500">
                {{ filtrados.length }} {{ filtrados.length === 1 ? 'modelo encontrado' : 'modelos encontrados' }}
            </p>

            <!-- Grid -->
            <div
                v-if="filtrados.length"
                class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <button
                    v-for="produto in filtrados"
                    :key="produto.id"
                    type="button"
                    class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-neutral-100 text-left shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600"
                    @click="abrirProduto(produto)"
                >
                    <img
                        :src="produto.imagem"
                        :alt="produto.titulo"
                        loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent" />
                    <div class="absolute inset-x-0 bottom-0 p-4">
                        <span class="inline-block rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-medium text-white backdrop-blur-sm">
                            {{ produto.categoria }}
                        </span>
                        <h3 class="mt-1.5 text-base font-semibold text-white">
                            {{ produto.titulo }}
                        </h3>
                    </div>
                </button>
            </div>

            <div
                v-else
                class="mt-6 rounded-2xl border border-dashed border-neutral-300 bg-neutral-50 px-6 py-16 text-center"
            >
                <p class="text-neutral-500">
                    Nenhum modelo encontrado com esses filtros.
                </p>
                <button
                    type="button"
                    class="mt-4 text-sm font-medium text-primary-600 hover:text-primary-700"
                    @click="categoriaAtiva = 'todas'; ambienteAtivo = 'todos'; busca = ''"
                >
                    Limpar filtros
                </button>
            </div>
        </section>

        <!-- Lightbox -->
        <Teleport to="body">
            <!-- Fundo escurecido -->
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="selecionado"
                    class="fixed inset-0 z-[60] bg-black/80 backdrop-blur-sm"
                    @click="fechar"
                />
            </Transition>

            <!-- Painel do produto -->
            <Transition
                enter-active-class="transition duration-300 ease-out delay-100"
                enter-from-class="opacity-0 scale-95 translate-y-4"
                enter-to-class="opacity-100 scale-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 scale-100 translate-y-0"
                leave-to-class="opacity-0 scale-95 translate-y-2"
            >
                <div
                    v-if="selecionado"
                    class="pointer-events-none fixed inset-0 z-[61] flex items-center justify-center p-3 sm:p-8"
                    role="dialog"
                    aria-modal="true"
                    :aria-label="selecionado.titulo"
                >
                    <button
                        type="button"
                        class="pointer-events-auto absolute right-3 top-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-sm transition-colors hover:bg-black/70 sm:right-4 sm:top-4 sm:h-10 sm:w-10"
                        aria-label="Fechar"
                        @click="fechar"
                    >
                        <X :size="20" />
                    </button>

                    <!-- Setas de produto -->
                    <button
                        v-if="filtrados.length > 1"
                        type="button"
                        class="pointer-events-auto absolute left-3 top-1/2 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-black/50 text-white shadow-lg backdrop-blur-sm transition-colors hover:bg-black/70 sm:flex sm:h-11 sm:w-11"
                        aria-label="Modelo anterior"
                        @click="irParaProduto(-1)"
                    >
                        <ChevronLeft :size="22" />
                    </button>
                    <button
                        v-if="filtrados.length > 1"
                        type="button"
                        class="pointer-events-auto absolute right-3 top-1/2 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-black/50 text-white shadow-lg backdrop-blur-sm transition-colors hover:bg-black/70 sm:flex sm:h-11 sm:w-11"
                        aria-label="Próximo modelo"
                        @click="irParaProduto(1)"
                    >
                        <ChevronRight :size="22" />
                    </button>

                    <div
                        class="pointer-events-auto flex max-h-full w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl lg:flex-row"
                        @touchstart="touchstartProduto"
                        @touchend="touchendProduto"
                    >
                        <!-- Imagens -->
                        <div class="relative flex min-h-0 flex-1 flex-col bg-neutral-950 lg:w-3/5">
                            <div class="relative flex h-[36vh] shrink-0 items-center justify-center p-3 sm:h-[48vh] lg:h-[58vh]">
                                <Transition
                                    enter-active-class="transition duration-200 ease-out"
                                    enter-from-class="opacity-0 scale-95"
                                    enter-to-class="opacity-100 scale-100"
                                    leave-active-class="transition duration-150 ease-in"
                                    leave-from-class="opacity-100"
                                    leave-to-class="opacity-0"
                                    mode="out-in"
                                >
                                    <img
                                        v-if="fotoExibida"
                                        :key="fotoExibida.src"
                                        :src="fotoExibida.src"
                                        :alt="fotoExibida.alt"
                                        class="max-h-full max-w-full object-contain"
                                    />
                                </Transition>

                                <p
                                    v-if="filtrados.length > 1"
                                    class="absolute bottom-2 left-1/2 z-10 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded-full bg-black/60 px-3 py-1.5 text-xs font-medium text-white backdrop-blur-sm sm:hidden"
                                >
                                    <MoveHorizontal :size="14" aria-hidden="true" />
                                    Arraste para o lado para ver mais produtos
                                </p>

                                <template v-if="selecionado.imagens.length > 1">
                                    <button
                                        type="button"
                                        class="absolute left-2 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/50 text-white backdrop-blur-sm transition-colors hover:bg-black/70"
                                        aria-label="Foto anterior"
                                        @click="irParaFoto(-1)"
                                    >
                                        <ChevronLeft :size="18" />
                                    </button>
                                    <button
                                        type="button"
                                        class="absolute right-2 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/50 text-white backdrop-blur-sm transition-colors hover:bg-black/70"
                                        aria-label="Próxima foto"
                                        @click="irParaFoto(1)"
                                    >
                                        <ChevronRight :size="18" />
                                    </button>
                                </template>
                            </div>

                            <div
                                v-if="selecionado.imagens.length > 1"
                                class="flex gap-1.5 overflow-x-auto px-3 pb-3 sm:gap-2 sm:px-4 sm:pb-4"
                            >
                                <button
                                    v-for="(foto, i) in selecionado.imagens"
                                    :key="foto.src"
                                    type="button"
                                    class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border-2 transition-colors sm:h-16 sm:w-16"
                                    :class="i === fotoAtual ? 'border-primary-500' : 'border-transparent opacity-60 hover:opacity-100'"
                                    @click="fotoAtual = i"
                                >
                                    <img :src="foto.src" :alt="foto.alt" class="h-full w-full object-cover" loading="lazy" />
                                </button>
                            </div>
                        </div>

                        <!-- Informações -->
                        <div class="flex min-h-0 flex-col overflow-y-auto p-4 sm:p-6 lg:w-2/5">
                            <span class="w-fit rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-primary-700">
                                {{ selecionado.categoria }}
                            </span>
                            <h2 class="mt-3 text-xl font-bold text-neutral-950 sm:text-2xl">
                                {{ selecionado.titulo }}
                            </h2>

                            <p v-if="selecionado.descricao" class="mt-4 leading-7 text-neutral-600">
                                {{ selecionado.descricao }}
                            </p>
                            <p v-if="selecionado.textoAdicional" class="mt-3 leading-7 text-neutral-600">
                                {{ selecionado.textoAdicional }}
                            </p>

                            <div v-if="selecionado.tecidos.length" class="mt-5">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">
                                    Tecidos
                                </h3>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <span
                                        v-for="tecido in selecionado.tecidos"
                                        :key="tecido"
                                        class="rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700"
                                    >
                                        {{ tecido }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="selecionado.ambientes.length" class="mt-5">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">
                                    Ambientes
                                </h3>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <span
                                        v-for="ambiente in selecionado.ambientes"
                                        :key="ambiente"
                                        class="rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700"
                                    >
                                        {{ ambiente }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-auto pt-6">
                                <BaseButton
                                    :href="whatsappUrl(mensagemOrcamento)"
                                    variant="solid"
                                    size="lg"
                                    class="w-full"
                                    external
                                >
                                    Solicitar orçamento
                                </BaseButton>
                                <Link
                                    href="/contato"
                                    class="mt-3 block text-center text-sm font-medium text-neutral-500 transition-colors hover:text-primary-600"
                                    @click="fechar"
                                >
                                    Ou preencha o formulário de orçamento
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>
