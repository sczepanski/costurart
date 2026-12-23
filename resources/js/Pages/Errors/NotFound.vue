<script setup>
import { Link } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import SiteLayout from '../../Layouts/SiteLayout.vue';
import SeoHead from '../../Components/SeoHead.vue';
import BaseButton from '../../Components/BaseButton.vue';

defineOptions({
    layout: SiteLayout,
});
</script>

<template>
    <SeoHead
        title="Página não encontrada — Costurart"
        description="A página que você procura não existe ou foi movida."
        path="/404"
    />
    <Head>
        <meta name="robots" content="noindex, nofollow" />
    </Head>

    <main class="flex min-h-[60vh] items-center justify-center bg-white px-6 py-20">
        <div class="max-w-lg text-center">
            <p class="font-pacifico text-7xl text-primary-600">404</p>
            <h1 class="mt-4 text-2xl font-bold text-neutral-950 sm:text-3xl">
                Página não encontrada
            </h1>
            <p class="mt-3 leading-7 text-neutral-600">
                O endereço que você tentou acessar não existe ou foi movido.
                Volte para a página inicial ou explore nosso catálogo.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <BaseButton href="/" variant="solid">
                    Ir para o início
                </BaseButton>
                <BaseButton href="/produtos" variant="outline">
                    Ver produtos
                </BaseButton>
                <Link
                    href="/contato"
                    class="text-sm font-medium text-neutral-500 transition-colors hover:text-primary-600"
                >
                    Falar com a loja
                </Link>
            </div>
        </div>
    </main>
</template>
