<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { Trash2 } from 'lucide-vue-next';

const props = defineProps({
    texto: {
        type: String,
        default: 'Excluir?',
    },
});

const emit = defineEmits(['confirmar']);

const confirmando = ref(false);
let timeoutConfirmacao;

const pedirExclusao = () => {
    confirmando.value = true;
    clearTimeout(timeoutConfirmacao);
    timeoutConfirmacao = setTimeout(() => confirmando.value = false, 3000);
};

const confirmar = () => {
    clearTimeout(timeoutConfirmacao);
    confirmando.value = false;
    emit('confirmar');
};

const cancelar = () => {
    clearTimeout(timeoutConfirmacao);
    confirmando.value = false;
};

onBeforeUnmount(() => clearTimeout(timeoutConfirmacao));
</script>

<template>
    <div class="relative shrink-0">
        <button
            type="button"
            class="cursor-pointer rounded-lg p-2 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600"
            title="Remover"
            @click="pedirExclusao"
        >
            <Trash2 :size="16" aria-hidden="true" />
        </button>

        <Transition name="pop">
            <div
                v-if="confirmando"
                class="absolute bottom-full right-0 z-30 mb-2 flex items-center gap-2 whitespace-nowrap rounded-xl border border-neutral-200 bg-neutral-100 px-3 py-2 shadow-lg"
            >
                <span class="text-xs font-medium text-neutral-700">{{ texto }}</span>
                <button
                    type="button"
                    class="cursor-pointer rounded-lg bg-red-500 px-2.5 py-1 text-xs font-semibold text-white transition-colors hover:bg-red-600"
                    @click="confirmar"
                >
                    Sim
                </button>
                <button
                    type="button"
                    class="cursor-pointer rounded-lg bg-neutral-200 px-2.5 py-1 text-xs font-semibold text-neutral-600 transition-colors hover:bg-neutral-300"
                    @click="cancelar"
                >
                    Não
                </button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.pop-enter-active,
.pop-leave-active {
    transition: opacity 200ms ease, transform 200ms cubic-bezier(0.21, 0.61, 0.36, 1);
    transform-origin: bottom right;
}

.pop-enter-from,
.pop-leave-to {
    opacity: 0;
    transform: scale(0.9) translateY(6px);
}

@media (prefers-reduced-motion: reduce) {
    .pop-enter-active,
    .pop-leave-active {
        transition: none;
    }
}
</style>
