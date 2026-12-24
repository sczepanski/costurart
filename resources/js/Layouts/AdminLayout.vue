<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { CheckCircle2, ClipboardList, House, Layers, LayoutDashboard, LogOut, Mail, Menu, Package, Palette, Tags, X } from 'lucide-vue-next';

const page = usePage();
const user = page.props.auth?.user;

const menuAberto = ref(false);
watch(() => page.url, () => { menuAberto.value = false; });

// Pathname sem query: anima entre rotas diferentes, mas não a cada busca/filtro/paginação
const chavePagina = computed(() => page.url.split('?')[0]);

const stats = computed(() => page.props.adminStats);

const toasts = ref([]);
let proximoToast = 0;
const timeoutsToast = new Set();

const removerToast = (id) => {
    toasts.value = toasts.value.filter((t) => t.id !== id);
};

watch(() => page.props.flash, (flashProps) => {
    const mensagem = flashProps?.sucesso;
    if (!mensagem) return;

    const id = ++proximoToast;
    toasts.value.push({ id, mensagem });

    const timeout = setTimeout(() => {
        timeoutsToast.delete(timeout);
        removerToast(id);
    }, 3000);
    timeoutsToast.add(timeout);
}, { immediate: true });

onBeforeUnmount(() => timeoutsToast.forEach(clearTimeout));

const nav = [
    { label: 'Dashboard', to: '/admin', icon: LayoutDashboard, exato: true },
    { label: 'Produtos', to: '/admin/produtos', icon: Package },
];

const cadastros = [
    { label: 'Categorias', to: '/admin/cadastros/categorias', icon: Tags },
    { label: 'Tecidos', to: '/admin/cadastros/tecidos', icon: Layers },
    { label: 'Cores', to: '/admin/cadastros/cores', icon: Palette },
    { label: 'Ambientes', to: '/admin/cadastros/ambientes', icon: House },
];

const atendimento = [
    { label: 'Orçamentos', to: '/admin/orcamentos', icon: ClipboardList },
    { label: 'Mensagens', to: '/admin/mensagens', icon: Mail },
];

const ativo = (item) => item.exato ? page.url === item.to : page.url.startsWith(item.to);

const sair = () => router.post('/admin/logout');
</script>

<template>
    <div class="flex min-h-screen bg-gradient-to-br from-primary-50/70 via-neutral-50 to-neutral-100">
        <Head>
            <title>Admin — Costurart</title>
            <meta name="robots" content="noindex, nofollow" />
        </Head>
        <!-- Backdrop mobile -->
        <div
            v-if="menuAberto"
            class="fixed inset-0 z-30 bg-black/40 md:hidden"
            aria-hidden="true"
            @click="menuAberto = false"
        />

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col border-r border-primary-100 bg-white shadow-[4px_0_16px_-8px_rgb(37_99_235/0.15)] transition-transform duration-200 md:static md:z-auto md:w-56 md:translate-x-0 md:shadow-none"
            :class="menuAberto ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-16 items-center justify-between border-b border-primary-100/70 px-5">
                <div class="flex items-center gap-2">
                    <img :src="'/apple-touch-icon.png'" alt="" class="size-7 rounded-lg">
                    <span class="font-pacifico text-xl text-neutral-800">Costurart</span>
                </div>
                <button
                    type="button"
                    class="cursor-pointer rounded-lg p-1.5 text-neutral-500 hover:bg-neutral-100 hover:text-neutral-800 md:hidden"
                    aria-label="Fechar menu"
                    @click="menuAberto = false"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 p-3">
                <Link
                    v-for="item in nav"
                    :key="item.to"
                    :href="item.to"
                    :class="ativo(item) ? 'nav-link-ativo' : 'nav-link'"
                >
                    <component :is="item.icon" :size="18" aria-hidden="true" />
                    {{ item.label }}
                </Link>

                <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wide text-neutral-400">Cadastros</p>
                <Link
                    v-for="item in cadastros"
                    :key="item.to"
                    :href="item.to"
                    :class="ativo(item) ? 'nav-link-ativo' : 'nav-link'"
                >
                    <component :is="item.icon" :size="18" aria-hidden="true" />
                    {{ item.label }}
                </Link>

                <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wide text-neutral-400">Atendimento</p>
                <Link
                    v-for="item in atendimento"
                    :key="item.to"
                    :href="item.to"
                    :class="ativo(item) ? 'nav-link-ativo' : 'nav-link'"
                >
                    <component :is="item.icon" :size="18" aria-hidden="true" />
                    {{ item.label }}
                </Link>
            </nav>

            <div class="border-t border-primary-100/70 bg-primary-50/40 p-3">
                <p class="truncate px-3 text-xs text-neutral-400">{{ user?.email }}</p>
                <button
                    type="button"
                    class="mt-1 flex w-full cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-neutral-600 transition-colors hover:bg-neutral-100 hover:text-neutral-900"
                    @click="sair"
                >
                    <LogOut :size="18" aria-hidden="true" />
                    Sair
                </button>
            </div>
        </aside>

        <!-- Conteúdo -->
        <div class="flex min-w-0 flex-1 flex-col">
            <div class="flex h-14 items-center gap-3 border-b border-neutral-200 bg-white px-4 md:hidden">
                <button
                    type="button"
                    class="cursor-pointer rounded-lg p-1.5 text-neutral-600 hover:bg-neutral-100"
                    aria-label="Abrir menu"
                    @click="menuAberto = true"
                >
                    <Menu :size="20" aria-hidden="true" />
                </button>
                <span class="hidden font-pacifico text-lg text-neutral-800 min-[400px]:block">Costurart</span>
                <div v-if="stats" class="ml-auto flex items-center gap-2">
                    <span class="group relative">
                        <Link
                            href="/admin/produtos"
                            class="flex items-center gap-1.5 rounded-full bg-neutral-100 px-3 py-1.5 text-xs font-semibold text-neutral-600"
                            aria-label="Produtos cadastrados"
                        >
                            <Package :size="15" aria-hidden="true" />
                            {{ stats.produtos }}
                        </Link>
                        <span class="pointer-events-none absolute left-1/2 top-full z-50 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-lg bg-neutral-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">Produtos cadastrados</span>
                    </span>
                    <span class="group relative">
                        <Link
                            href="/admin/orcamentos?status=novo"
                            class="flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold"
                            :class="stats.orcamentosNovos ? 'bg-primary-50 text-primary-700' : 'bg-neutral-100 text-neutral-600'"
                            aria-label="Orçamentos novos"
                        >
                            <ClipboardList :size="15" aria-hidden="true" />
                            {{ stats.orcamentosNovos }}
                        </Link>
                        <span class="pointer-events-none absolute left-1/2 top-full z-50 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-lg bg-neutral-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">Orçamentos novos</span>
                    </span>
                    <span class="group relative">
                        <Link
                            href="/admin/mensagens"
                            class="flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold"
                            :class="stats.mensagensNaoLidas ? 'bg-blue-50 text-blue-700' : 'bg-neutral-100 text-neutral-600'"
                            aria-label="Mensagens não lidas"
                        >
                            <Mail :size="15" aria-hidden="true" />
                            {{ stats.mensagensNaoLidas }}
                        </Link>
                        <span class="pointer-events-none absolute left-1/2 top-full z-50 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-lg bg-neutral-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">Mensagens não lidas</span>
                    </span>
                </div>
            </div>
            <header class="hidden h-16 items-center justify-between border-b border-neutral-200 bg-white px-6 md:flex">
                <slot name="header" />
                <div class="flex items-center gap-4">
                    <div v-if="stats" class="hidden items-center gap-2 lg:flex">
                        <span class="group relative">
                            <Link
                                href="/admin/produtos"
                                class="flex items-center gap-1.5 rounded-full bg-neutral-100 px-2.5 py-1 text-xs font-medium text-neutral-600 transition-colors hover:bg-neutral-200"
                                aria-label="Produtos cadastrados"
                            >
                                <Package :size="13" aria-hidden="true" />
                                {{ stats.produtos }}
                            </Link>
                            <span class="pointer-events-none absolute left-1/2 top-full z-50 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-lg bg-neutral-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">Produtos cadastrados</span>
                        </span>
                        <span class="group relative">
                            <Link
                                href="/admin/orcamentos?status=novo"
                                class="flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium transition-colors"
                                :class="stats.orcamentosNovos ? 'bg-primary-50 text-primary-700 hover:bg-primary-100' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200'"
                                aria-label="Orçamentos novos"
                            >
                                <ClipboardList :size="13" aria-hidden="true" />
                                {{ stats.orcamentosNovos }}
                            </Link>
                            <span class="pointer-events-none absolute left-1/2 top-full z-50 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-lg bg-neutral-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">Orçamentos novos</span>
                        </span>
                        <span class="group relative">
                            <Link
                                href="/admin/mensagens"
                                class="flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium transition-colors"
                                :class="stats.mensagensNaoLidas ? 'bg-blue-50 text-blue-700 hover:bg-blue-100' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200'"
                                aria-label="Mensagens não lidas"
                            >
                                <Mail :size="13" aria-hidden="true" />
                                {{ stats.mensagensNaoLidas }}
                            </Link>
                            <span class="pointer-events-none absolute left-1/2 top-full z-50 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-lg bg-neutral-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">Mensagens não lidas</span>
                        </span>
                    </div>
                    <a href="/" class="text-sm text-neutral-500 transition-colors hover:text-primary-600">Ver site ↗</a>
                </div>
            </header>

            <main class="flex-1 p-6">
                <Transition name="pagina" mode="out-in">
                    <div :key="chavePagina">
                        <slot />
                    </div>
                </Transition>
            </main>
        </div>

        <TransitionGroup name="toast" tag="div" class="fixed right-6 top-6 z-50 flex w-80 flex-col gap-3">
            <div
                v-for="toast in toasts"
                :key="toast.id"
                class="overflow-hidden rounded-xl border border-emerald-300 bg-emerald-50 shadow-lg"
            >
                <div class="flex items-center gap-3 px-4 py-3">
                    <CheckCircle2 :size="20" class="shrink-0 text-emerald-600" aria-hidden="true" />
                    <p class="text-sm font-medium text-neutral-700">{{ toast.mensagem }}</p>
                </div>
                <div class="h-1 w-full bg-emerald-200">
                    <div class="toast-barra h-full bg-emerald-500" />
                </div>
            </div>
        </TransitionGroup>
    </div>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active,
.toast-move {
    transition: opacity 250ms ease, transform 250ms cubic-bezier(0.21, 0.61, 0.36, 1);
}

.toast-enter-from {
    opacity: 0;
    transform: translateY(-8px) scale(0.97);
}

.toast-leave-to {
    opacity: 0;
    transform: translateY(-12px);
}

.toast-barra {
    width: 100%;
    animation: esvaziar-toast 3s linear forwards;
}

@keyframes esvaziar-toast {
    from {
        width: 100%;
    }

    to {
        width: 0%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .toast-enter-active,
    .toast-leave-active,
    .toast-barra {
        transition: none;
        animation: none;
    }
}
</style>
