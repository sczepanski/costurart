<script setup>
import SiteLayout from '../../Layouts/SiteLayout.vue';
import HeroBanner from '../../Components/HeroBanner.vue';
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
        <HeroBanner
            title="Catálogo completo."
            subtitle="Modelos de cortinas, persianas e acessórios feitos sob medida para o seu espaço."
            image="/images/hero-banner.webp"
            button-text="Ver modelos"
            button-link="#catalogo"
        />

        <div id="catalogo">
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
        </div>
        <AcessoriosDescription :acessorios="acessorios" />
    </div>
</template>
