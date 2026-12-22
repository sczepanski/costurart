<script setup>
import SiteLayout from '../Layouts/SiteLayout.vue';
import ModelsDescription from '../Components/ModelsDescription.vue';

defineOptions({
    layout: SiteLayout,
});

defineProps({
    type: {
        type: Object,
        required: true,
    },
    models: {
        type: Array,
        required: true,
    },
    defaultModel: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <ModelsDescription :type="type" :models="models" :default-model="defaultModel" />
</template>
