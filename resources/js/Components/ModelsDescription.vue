<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

import ImageCarousel from "./ImageCarousel.vue";
import IconCard from "./IconCard.vue";
import { iconeDe } from '../composables/useIcone.js';

const props = defineProps({
    type: {
        type: Object,
        required: true
    },
    models: {
        type: Array,
        required: true
    },
    defaultModel: {
        type: String,
        default: ''
    }
});

const confianca = [
    { icon: 'Ruler', label: 'Feita sob medida' },
    { icon: 'Wrench', label: 'Instalação inclusa' },
    { icon: 'Clock', label: 'Resposta em até 24h' },
];

const selectedModel = ref(props.defaultModel || props.models[0]?.name || '');

const tipoOrcamento = computed(() => ({ Cortinas: 'Cortina', Persianas: 'Persiana' })[props.type.title] ?? props.type.title);
const urlOrcamento = computed(() => `/contato?tipo=${encodeURIComponent(tipoOrcamento.value)}&modelo=${encodeURIComponent(selectedModel.value)}`);

const currentModel = computed(() => props.models.find(m => m.name === selectedModel.value));
const currentImages = computed(() => {
    const images = currentModel.value?.images || [];
    return images.map((img, index) => ({
        src: typeof img === 'string' ? img : img.src,
        alt: (typeof img === 'string' ? null : img.alt) || `${currentModel.value?.title} - Imagem ${index + 1}`
    }));
});

const selectModel = (modelName) => {
    selectedModel.value = modelName;
};
</script>

<template>
    <section class="px-6 py-20 md:py-28 bg-light">
        <div class="mx-auto max-w-7xl">
            <div class="text-center">
                <h2 class="text-4xl font-medium text-neutral-800">{{ type.title }}</h2>
                <p class="text-xl font text-neutral-500 mt-2 whitespace-pre-line">{{ type.description }}</p>
            </div>

            <ul class="flex gap-24 items-center justify-center text-lg tracking-wider border-b-2 border-neutral-200 w-fit mx-auto px-8 py-4 mt-6">
                <li
                    v-for="model in models"
                    :key="model.name"
                    @click="selectModel(model.name)"
                    class="cursor-pointer transition-colors duration-200"
                    :class="selectedModel === model.name ? 'text-blue-600 font-semibold' : 'text-neutral-500 hover:text-neutral-700'"
                >
                    {{ model.name }}
                </li>
            </ul>

            <Transition name="model-fade" mode="out-in">
                <div
                    v-if="selectedModel"
                    :key="selectedModel"
                    class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12 items-center"
                >
                    <!-- Descrição (3 colunas) -->
                    <div class="lg:col-span-2 space-y-6">
                        <div>
                            <h3 class="text-2xl font-medium text-neutral-800">Modelo - {{ currentModel?.title }}</h3>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="text-sm font-medium text-neutral-600">Disponível em:</span>
                                <span
                                    v-for="f in currentModel?.fabrics"
                                    :key="f"
                                    class="rounded-full border px-3 py-1 text-sm"
                                    :class="f === currentModel?.fabric
                                        ? 'border-blue-600 bg-blue-50 font-medium text-blue-700'
                                        : 'border-neutral-200 text-neutral-600'"
                                >
                                    {{ f }}
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <p class="text-neutral-600 leading-relaxed">{{ currentModel?.description }}</p>
                            <p class="text-neutral-600 leading-relaxed">{{ currentModel?.additional }}</p>
                        </div>

                        <ul class="flex gap-4 divide-x divide-neutral-300">
                            <li
                                v-for="item in currentModel?.highlights"
                                :key="item.label"
                                class="flex items-center gap-2.5 text-neutral-700 pr-4 first:pl-0"
                            >
                                <component :is="iconeDe(item.icon)" :size="20" :stroke-width="1.8" class="shrink-0 text-blue-600" aria-hidden="true" />
                                <span>{{ item.label }}</span>
                            </li>
                        </ul>

                        <div>
                            <p class="text-neutral-600 mb-4 font-medium">Perfeito para estes ambientes:</p>

                            <div class="flex gap-4 flex-wrap">
                                <IconCard
                                    v-for="ambiente in currentModel?.ambientes"
                                    :key="ambiente.label"
                                    :icon="ambiente.icon"
                                    :label="ambiente.label"
                                    :icon-size="24"
                                    :stroke-width="1.8"
                                    card-size="h-24 w-24"
                                />
                            </div>
                        </div>

                        <div>
                            <Link
                                :href="urlOrcamento"
                                class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 font-semibold text-white button-solid shadow-lg transition-all duration-300 ease-out hover:brightness-125 active:scale-95"
                                :style="{ '--button-shadow-color': 'var(--color-primary-600)' }"
                            >
                                Solicite seu orçamento
                            </Link>

                            <ul class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm text-neutral-500">
                                <li v-for="item in confianca" :key="item.label" class="flex items-center gap-1.5">
                                    <component :is="iconeDe(item.icon)" :size="16" :stroke-width="1.8" class="text-neutral-400" aria-hidden="true" />
                                    {{ item.label }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Carrossel de Imagens (2 colunas) -->
                    <div class="lg:col-span-1">
                        <ImageCarousel
                            :images="currentImages"
                            :autoplay="8"
                            :show-details-button="false"
                            :rounded="'rounded-xl'"
                        />
                    </div>
                </div>
            </Transition>
        </div>
    </section>
</template>

<style scoped>
/* Animação de troca de modelo */
.model-fade-enter-active,
.model-fade-leave-active {
    transition: opacity 300ms ease, transform 300ms ease;
}

.model-fade-enter-from {
    opacity: 0;
    transform: translateY(-10px);
}

.model-fade-leave-to {
    opacity: 0;
    transform: translateY(10px);
}

/* Respeitar preferência de redução de movimento */
@media (prefers-reduced-motion: reduce) {
    .model-fade-enter-active,
    .model-fade-leave-active {
        transition: none;
    }

    .model-fade-enter-from,
    .model-fade-leave-to {
        opacity: 1;
        transform: none;
    }
}
</style>
