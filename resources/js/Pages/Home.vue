<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SiteLayout from '../Layouts/SiteLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import HeroBanner from '../Components/HeroBanner.vue';
import ProductCategorySection from "../Components/ProductCategorySection.vue";
import TrustBar from "../Components/TrustBar.vue";
import ModelsGallery from "../Components/ModelsGallery.vue";
import AboutSection from "../Components/AboutSection.vue";
import { useContact } from '../composables/useContact.js';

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

const { contact } = useContact();

const jsonLd = computed(() => JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'HomeAndConstructionBusiness',
    name: 'Costurart',
    description: 'Cortinas, persianas, tecidos e acessórios sob medida.',
    url: usePage().props.appUrl,
    image: `${usePage().props.appUrl}/images/hero-banner.webp`,
    ...(contact.value.phone ? { telephone: contact.value.phone } : {}),
    ...(contact.value.email ? { email: contact.value.email } : {}),
    ...(contact.value.address ? { address: { '@type': 'PostalAddress', streetAddress: contact.value.address } } : {}),
}));
</script>

<template>
    <SeoHead
        title="Costurart — Cortinas, persianas e decoração sob medida"
        description="Cortinas, persianas, tecidos e acessórios feitos sob medida para o seu espaço. Solicite seu orçamento pelo WhatsApp."
        path="/"
    />
<!--    <script type="application/ld+json" v-text="jsonLd" />-->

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
        description="Cada projeto é feito sob medida, com atendimento próximo e atenção a cada detalhe, para o resultado ser exatamente o que você imaginou."
        image="/images/imagem_loja.png"
        image-alt="Ambiente decorado com cortinas da loja"
    />
</template>
