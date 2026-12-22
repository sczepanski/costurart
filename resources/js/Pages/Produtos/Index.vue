<script setup>
import SiteLayout from '../../Layouts/SiteLayout.vue';
import ModelsDescription from '../../Components/ModelsDescription.vue';
import AcessoriosDescription from '../../Components/AcessoriosDescription.vue';

defineOptions({
    layout: SiteLayout,
});

defineProps({
    cortinas: {
        type: Object,
        required: true,
    },
    persianas: {
        type: Object,
        required: true,
    },
    acessorios: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div>
        <ModelsDescription
            :type="cortinas.type"
            :models="cortinas.models"
            :default-model="cortinas.defaultModel"
        />
        <ModelsDescription
            :type="persianas.type"
            :models="persianas.models"
            :default-model="persianas.defaultModel"
        />
        <AcessoriosDescription :acessorios="acessorios" />
    </div>
</template>
