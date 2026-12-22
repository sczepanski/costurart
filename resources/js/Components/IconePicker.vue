<script setup>
import { ref } from 'vue';
import { ChevronDown } from 'lucide-vue-next';
import { iconeDe } from '../composables/useIcone.js';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    icones: {
        type: Array,
        required: true,
    },
    label: {
        type: String,
        default: 'Escolher ícone',
    },
});

const emit = defineEmits(['update:modelValue']);

const aberto = ref(false);

const escolher = (icone) => {
    emit('update:modelValue', icone);
    aberto.value = false;
};

const limpar = () => {
    emit('update:modelValue', '');
    aberto.value = false;
};
</script>

<template>
    <div class="relative">
        <button
            type="button"
            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-left text-sm text-neutral-900 transition-colors hover:border-primary-400 focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30"
            :class="modelValue ? 'font-medium text-primary-700' : ''"
            @click="aberto = !aberto"
        >
            <span class="flex min-w-0 items-center gap-2">
                <component
                    :is="modelValue ? iconeDe(modelValue) : null"
                    v-if="modelValue"
                    :size="16"
                    :stroke-width="1.8"
                    class="shrink-0"
                    aria-hidden="true"
                />
                <span class="truncate">{{ modelValue || label }}</span>
            </span>
            <ChevronDown :size="16" class="shrink-0 text-neutral-400 transition-transform" :class="aberto ? 'rotate-180' : ''" aria-hidden="true" />
        </button>

        <template v-if="aberto">
            <div class="fixed inset-0 z-40" @click="aberto = false" />
            <div class="absolute left-0 top-full z-50 mt-1 w-full min-w-56 rounded-xl border border-neutral-200 bg-white p-2 shadow-lg">
                <div class="grid grid-cols-6 gap-1">
                    <button
                        v-for="icone in icones"
                        :key="icone"
                        type="button"
                        :title="icone"
                        class="flex aspect-square cursor-pointer items-center justify-center rounded-lg transition"
                        :class="modelValue === icone
                            ? 'bg-primary-100 text-primary-700'
                            : 'text-neutral-500 hover:bg-neutral-100 hover:text-primary-600'"
                        @click="escolher(icone)"
                    >
                        <component :is="iconeDe(icone)" :size="18" :stroke-width="1.8" aria-hidden="true" />
                    </button>
                </div>
                <button
                    v-if="modelValue"
                    type="button"
                    class="mt-1 w-full cursor-pointer rounded-lg px-2 py-1.5 text-xs font-medium text-neutral-500 transition-colors hover:bg-neutral-100 hover:text-red-600"
                    @click="limpar"
                >
                    Remover ícone
                </button>
            </div>
        </template>
    </div>
</template>
