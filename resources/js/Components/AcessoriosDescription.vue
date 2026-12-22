<script setup>
import { ref } from 'vue';
import { MessageCircle } from "lucide-vue-next";
import { router } from "@inertiajs/vue3";

import Almofadas from "../../../public/images/accesorios/almofadas.webp";
import Deslizantes from "../../../public/images/accesorios/deslizantes.webp";
import Entretelas from "../../../public/images/accesorios/entretelas.webp";
import Ilhos from "../../../public/images/accesorios/ilhos.webp";
import Kitwave from "../../../public/images/accesorios/kitwave.webp";
import Pingentes from "../../../public/images/accesorios/pingentes.webp";
import Tecidos from "../../../public/images/accesorios/tecidos.webp";
import Trilhosuico from "../../../public/images/accesorios/trilhosuico.webp";
import Varoes from "../../../public/images/accesorios/varoes.webp";
import BaseButton from "./BaseButton.vue";

const acessorios = [
    {
        titulo: 'Almofadas',
        link: '/produtos/almofadas',
        imagem: Almofadas
    },
    {
        titulo: 'Deslizantes',
        link: '/produtos/deslizantes',
        imagem: Deslizantes
    },
    {
        titulo: 'Entretelas',
        link: '/produtos/entretelas',
        imagem: Entretelas
    },
    {
        titulo: 'Ilhós',
        link: '/produtos/ilhos',
        imagem: Ilhos
    },
    {
        titulo: 'Kit Wave',
        link: '/produtos/kitwave',
        imagem: Kitwave
    },
    {
        titulo: 'Pingentes',
        link: '/produtos/pingentes',
        imagem: Pingentes
    },
    {
        titulo: 'Tecidos',
        link: '/produtos/tecidos',
        imagem: Tecidos
    },
    {
        titulo: 'Trilho Suíço',
        link: '/produtos/trilhosuico',
        imagem: Trilhosuico
    },
    {
        titulo: 'Varões',
        link: '/produtos/varoes',
        imagem: Varoes
    }
];

const activeTooltip = ref(null);

const toggleTooltip = (acessorio, event) => {
    if (activeTooltip.value?.titulo === acessorio.titulo) {
        activeTooltip.value = null;
        return;
    }

    const rect = event.currentTarget.getBoundingClientRect();
    activeTooltip.value = {
        titulo: acessorio.titulo,
        acessorio,
        x: event.clientX - rect.left,
        y: event.clientY - rect.top,
    };
};

const goToContato = (acessorio) => {
    router.visit(`/contato?item=${encodeURIComponent(acessorio.titulo)}`);
};
</script>

<template>
    <section class="px-6 py-20 md:py-28 bg-dark">
        <h2 class="text-3xl md:text-4xl font-bold text-white text-center mb-12">Acessórios</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mx-auto max-w-7xl">
            <div
                v-for="acessorio in acessorios"
                :key="acessorio.titulo"
                class="relative"
                @mouseleave="activeTooltip = null"
            >
                <button @click="(event) => toggleTooltip(acessorio, event)" class="block relative group w-full overflow-hidden rounded-xl cursor-pointer">
                    <img :src="acessorio.imagem" :alt="acessorio.titulo" class="aspect-square object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                    <div class="absolute bottom-0 left-0 right-0 p-4 dark-glass">
                        <h3 class="text-white text-lg font-medium text-center">{{ acessorio.titulo }}</h3>
                    </div>
                </button>

                <Transition name="tip">
                    <BaseButton
                        v-if="activeTooltip?.titulo === acessorio.titulo"
                        variant="solid"
                        size="sm"
                        class="tip absolute z-20 whitespace-nowrap"
                        :style="{ left: activeTooltip.x + 'px', top: activeTooltip.y + 'px' }"
                        @click="goToContato(activeTooltip.acessorio)"
                    >
                        Entrar em contato?
                        <MessageCircle :size="14" aria-hidden="true" />
                    </BaseButton>
                </Transition>
            </div>
        </div>
    </section>
</template>

<style scoped>
.tip {
    translate: -50% calc(-100% - 10px);
}

.tip-enter-active,
.tip-leave-active {
    transition: opacity 200ms ease, translate 200ms ease;
}

.tip-enter-from,
.tip-leave-to {
    opacity: 0;
    translate: -50% calc(-100% - 18px);
}

@media (prefers-reduced-motion: reduce) {
    .tip-enter-active,
    .tip-leave-active {
        transition: none;
    }
}
</style>
