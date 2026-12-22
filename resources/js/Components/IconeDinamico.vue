<script setup>
import { computed, defineAsyncComponent, markRaw } from 'vue';
import { CircleHelp } from 'lucide-vue-next';
import { iconeArquivos } from '../icones.js';

const props = defineProps({
    nome: {
        type: String,
        required: true,
    },
});

const arquivos = iconeArquivos;
const cache = new Map();
const fallback = markRaw(CircleHelp);

const paraKebab = (nome) => nome
    .replace(/Icon$/, '')
    .replace(/([a-z\d])([A-Z])/g, '$1-$2')
    .replace(/([A-Z]+)([A-Z][a-z\d])/g, '$1-$2')
    .toLowerCase();

const componente = computed(() => {
    const chave = paraKebab(props.nome);
    if (!chave) return fallback;
    if (!cache.has(chave)) {
        const loader = Object.entries(arquivos).find(([caminho]) => caminho.endsWith(`/${chave}.js`))?.[1];
        cache.set(chave, loader ? defineAsyncComponent(loader) : fallback);
    }
    return cache.get(chave);
});
</script>

<template>
    <component :is="componente" v-bind="$attrs" />
</template>
