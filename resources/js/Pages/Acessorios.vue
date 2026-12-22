<script setup>
import SiteLayout from '../Layouts/SiteLayout.vue';
import AcessoriosDescription from '../Components/AcessoriosDescription.vue';

defineOptions({
    layout: SiteLayout,
});

defineProps({
    acessorios: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <AcessoriosDescription :acessorios="acessorios" />
</template>
