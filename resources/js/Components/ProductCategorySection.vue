<script setup>
import {MoveUpRight} from "lucide-vue-next";
import {router} from "@inertiajs/vue3";
import BaseButton from './BaseButton.vue';
import ImageCarousel from './ImageCarousel.vue';

const props = defineProps({
    id: {
        type: String,
        default: 'cortina',
    },
    eyebrow: {
        type: String,
        default: '',
    },
    title: {
        type: String,
        default: 'Cortinas sob medida',
    },
    description: {
        type: String,
        default:
            'Transforme seus ambientes com cortinas feitas para combinar com seu estilo, suas necessidades e seu espaço.',
    },
    models: {
        type: Array,
        default: () => [
            {nome: 'Wave', icone: '/assets/icons/wave.svg'},
            {nome: 'Franzida', icone: '/assets/icons/franzido.svg'},
            {nome: 'Romana', icone: '/assets/icons/romana.svg'},
            {nome: 'Painel', icone: '/assets/icons/painel.svg'},
            {nome: 'Prega', icone: '/assets/icons/prega.svg'},
            {nome: 'Bando', icone: '/assets/icons/bando.svg'},
            {nome: 'Xale', icone: '/assets/icons/xale.svg'},
            {nome: 'Rolo', icone: '/assets/icons/rolo.svg'},
        ],
    },
    images: {
        type: Array,
        default: () => [],
    },
});

const handleDetailsClick = (image, index) => {
    console.log('Details clicked:', image, index);
    // Implementar navegação ou ação desejada
};

const handleModelClick = () => {
    router.get('/produtos');
};
</script>

<template>
    <section
        :id="id"
        class="px-6 py-20 md:py-28 bg-light"
    >
        <div
            class="mx-auto grid max-w-7xl items-center gap-y-8 lg:grid-cols-3 lg:gap-x-16"
        >
            <!-- Coluna de conteúdo -->
            <div class="min-w-0 lg:col-span-2">
                <div
                    class="text-sm font-semibold uppercase tracking-widest text-neutral-500 flex gap-1 items-center"
                >
                    <span class="text-sm text-primary-600" aria-hidden="true">✦</span>
                    {{ eyebrow }}
                </div>

                <h2
                    class="mt-4 text-3xl font-bold tracking-tight md:text-5xl"
                >
                    {{ title }}
                </h2>

                <p class="mt-2 max-w-xl text-base text-neutral-600">
                    {{ description }}
                </p>

                <!-- Modelos disponíveis -->
                <p class="mt-8 text-sm font-semibold uppercase tracking-widest text-neutral-500">
                    Disponíveis nos seguintes modelos
                </p>
                <section class="mt-4 flex flex-wrap items-center gap-3">
                    <div
                        v-for="model in models"
                        :key="model.nome"
                        @click="handleModelClick"
                        class="group relative flex h-24 w-24 flex-col items-center justify-center gap-1.5 rounded-xl border border-primary-600/20 bg-white p-2 shadow-md shadow-primary-600/10 transition-all duration-200 ease-out hover:-translate-y-1 hover:border-primary-600 hover:shadow-lg hover:shadow-primary-600/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2 cursor-pointer"
                    >
                        <img
                            :src="model.icone"
                            :alt="model.nome"
                            class="h-12 w-12 transition-transform duration-200 group-hover:scale-110"
                        />
                        <span class="text-sm font-medium text-primary-600">{{ model.nome }}</span>

                        <!-- seta que aparece no hover -->
                        <span
                            class="absolute right-1.5 top-1.5 text-primary-600 opacity-0 transition-opacity duration-200 group-hover:opacity-100"
                            aria-hidden="true"
                        >
            ↗
                        </span>
                    </div>
                </section>

                <div class="mt-8">
                    <BaseButton href="#modelos" variant="solid">
                        Conheça os modelos
                        <MoveUpRight :size="20" :stroke-width="2"/>
                    </BaseButton>
                </div>
            </div>

            <!-- Coluna do carrossel -->
            <div class="min-w-0 lg:col-span-1">
                <ImageCarousel
                    :images="images"
                    :autoplay=8
                    :show-details-button="true"
                    details-button-text="Ver detalhes"
                    @details-click="handleDetailsClick"
                />
            </div>
        </div>
    </section>
</template>
