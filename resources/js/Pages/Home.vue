<script setup>
import SiteLayout from '../Layouts/SiteLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import HeroBanner from '../Components/HeroBanner.vue';
import ProductCategorySection from "../Components/ProductCategorySection.vue";
import TrustBar from "../Components/TrustBar.vue";
import ModelsGallery from "../Components/ModelsGallery.vue";
import AboutSection from "../Components/AboutSection.vue";


defineOptions({
    layout: SiteLayout,
});

const props = defineProps({
    secoes: {
        type: Object,
        required: true,
    },
    galeria: {
        type: Array,
        default: () => [],
    },
});

const heroTitle = 'CORTINAS,\nPERSIANAS,\nTECIDOS &\nACESSÓRIOS.';

const secoes = [
    {
        id: 'cortinas',
        eyebrow: 'Aconchego e elegância',
        title: 'Cortinas que vestem o seu espaço',
        description: 'Tecidos escolhidos por você, acabamento feito com capricho e a medida exata da sua janela.',
        dados: props.secoes.cortinas,
    },
    {
        id: 'persianas',
        eyebrow: 'Luz e privacidade',
        title: 'Persianas que desenham a luz',
        description: 'Controle a entrada de luz, preserve sua privacidade e ganhe sofisticação com persianas sob medida.',
        dados: props.secoes.persianas,
    },
];

</script>

<template>
    <SeoHead
        title="Costurart — Cortinas, persianas e decoração sob medida"
        description="Cortinas, persianas, tecidos e acessórios feitos sob medida para o seu espaço. Solicite seu orçamento pelo WhatsApp."
        path="/"
    />

    <HeroBanner
        :title="heroTitle"
        subtitle="Tudo que seu ambiente precisa está aqui!"
        image="/images/hero-banner.webp"
        button-text="Conheça nossos modelos"
        button-link="#cortinas"
    />

    <ProductCategorySection
        v-for="secao in secoes"
        :key="secao.id"
        :id="secao.id"
        :autoplay="3"
        :eyebrow="secao.eyebrow"
        :title="secao.title"
        :description="secao.description"
        :models="secao.dados.models"
        :images="secao.dados.images"
    />

    <TrustBar/>

    <ModelsGallery
        id="modelos"
        :models="galeria"
        :autoplay="5"
        title="Um modelo para cada estilo"
        description="Conheça nossas cortinas, persianas e acessórios e descubra a que combina com o seu ambiente."
    />

    <AboutSection
        title="Do primeiro contato à instalação, com carinho"
        description="Há mais de 15 anos, atuamos no setor de cortinas e persianas sob medida, com muito amor, dedicação e atenção aos detalhes — para tornar o seu lar mais aconchegante, funcional e especial."
        image="/images/imagem_loja.png"
        image-alt="Ambiente decorado com cortinas da loja"
    />
</template>
