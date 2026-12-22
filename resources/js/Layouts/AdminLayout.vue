<script setup>
import { onBeforeUnmount, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { CheckCircle2, ClipboardList, House, Layers, LayoutDashboard, LogOut, Mail, Package, Palette, Store, Tags } from 'lucide-vue-next';

const page = usePage();
const user = page.props.auth?.user;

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
    <div class="flex min-h-screen bg-neutral-100">
        <Head>
            <title>Admin — Costurart</title>
            <meta name="robots" content="noindex, nofollow" />
        </Head>
        <!-- Sidebar -->
        <aside class="flex w-56 shrink-0 flex-col border-r border-neutral-200 bg-white">
            <div class="flex h-16 items-center gap-2 border-b border-neutral-200 px-5">
                <Store :size="20" class="text-primary-600" aria-hidden="true" />
                <span class="font-semibold text-neutral-800">Costurart Admin</span>
            </div>

            <nav class="flex-1 space-y-1 p-3">
                <Link
                    v-for="item in nav"
                    :key="item.to"
                    :href="item.to"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                    :class="ativo(item)
                        ? 'bg-primary-50 text-primary-700'
                        : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'"
                >
                    <component :is="item.icon" :size="18" aria-hidden="true" />
                    {{ item.label }}
                </Link>

                <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wide text-neutral-400">Cadastros</p>
                <Link
                    v-for="item in cadastros"
                    :key="item.to"
                    :href="item.to"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                    :class="ativo(item)
                        ? 'bg-primary-50 text-primary-700'
                        : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'"
                >
                    <component :is="item.icon" :size="18" aria-hidden="true" />
                    {{ item.label }}
                </Link>

                <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wide text-neutral-400">Atendimento</p>
                <Link
                    v-for="item in atendimento"
                    :key="item.to"
                    :href="item.to"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                    :class="ativo(item)
                        ? 'bg-primary-50 text-primary-700'
                        : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'"
                >
                    <component :is="item.icon" :size="18" aria-hidden="true" />
                    {{ item.label }}
                </Link>
            </nav>

            <div class="border-t border-neutral-200 p-3">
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
            <header class="flex h-16 items-center justify-between border-b border-neutral-200 bg-white px-6">
                <slot name="header" />
                <a href="/" class="text-sm text-neutral-500 transition-colors hover:text-primary-600">Ver site ↗</a>
            </header>

            <main class="flex-1 p-6">
                <slot />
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
