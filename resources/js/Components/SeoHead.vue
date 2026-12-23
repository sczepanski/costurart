<script setup>
import { Head, usePage } from '@inertiajs/vue3';

const props = defineProps({
    title: { type: String, required: true },
    description: { type: String, required: true },
    path: { type: String, default: '/' },
    image: { type: String, default: '/images/hero-banner.webp' },
});

const base = usePage().props.appUrl ?? '';
const canonical = `${base}${props.path}`;
const imagemUrl = props.image.startsWith('http') ? props.image : `${base}${props.image}`;
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta name="description" :content="description" />
        <link rel="canonical" :href="canonical" />
        <meta property="og:type" content="website" />
        <meta property="og:site_name" content="Costurart" />
        <meta property="og:title" :content="title" />
        <meta property="og:description" :content="description" />
        <meta property="og:url" :content="canonical" />
        <meta property="og:image" :content="imagemUrl" />
        <meta name="twitter:card" content="summary_large_image" />
    </Head>
</template>
