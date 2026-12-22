<script setup>
import { ref } from 'vue';
import {Send} from "lucide-vue-next";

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
import { useContact } from "../composables/useContact.js";

const { whatsappUrl } = useContact();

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

const isModalOpen = ref(false);
const selectedAcessorio = ref(null);

const openModal = (acessorio) => {
    selectedAcessorio.value = acessorio;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedAcessorio.value = null;
};

const sendToWhatsApp = () => {
    const url = whatsappUrl(`Olá! Gostaria de saber mais sobre ${selectedAcessorio.value.titulo}`);
    if (url) window.open(url, '_blank');
    closeModal();
};

</script>

<template>
    <section class="px-6 py-20 md:py-28 bg-dark">
        <h2 class="text-3xl md:text-4xl font-bold text-white text-center mb-12">Acessórios</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mx-auto max-w-7xl">
            <button v-for="acessorio in acessorios" :key="acessorio.titulo" @click="openModal(acessorio)" class="block relative group overflow-hidden rounded-xl cursor-pointer">
                <img :src="acessorio.imagem" :alt="acessorio.titulo" class="aspect-square object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                <div class="absolute bottom-0 left-0 right-0 p-4 dark-glass">
                    <h3 class="text-white text-lg font-medium text-center">{{ acessorio.titulo }}</h3>
                </div>
            </button>
        </div>
    </section>

    <!-- Modal -->
    <Transition name="modal">
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="closeModal">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-2xl p-8 max-w-md w-full mx-auto">
                <h2 class="text-2xl font-medium text-neutral-800 mb-2">Confirmar envio</h2>
                <p class="text-neutral-600 mb-6">Deseja enviar uma mensagem sobre <span class="font-semibold text-neutral-800">{{ selectedAcessorio?.titulo }}</span> diretamente para o WhatsApp?</p>
                <div class="flex gap-4 justify-between">
                    <BaseButton @click="closeModal" variant="outline" size="lg">
                        Voltar
                    </BaseButton>

                    <BaseButton @click="sendToWhatsApp" variant="solid" size="lg" color="success">
                        Entrar em Contato
                        <Send />
                    </BaseButton>
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 300ms ease, transform 300ms ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
    transform: scale(0.95);
}

.modal-enter-to,
.modal-leave-from {
    opacity: 1;
    transform: scale(1);
}

@media (prefers-reduced-motion: reduce) {
    .modal-enter-active,
    .modal-leave-active {
        transition: none;
    }

    .modal-enter-from,
    .modal-leave-to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
