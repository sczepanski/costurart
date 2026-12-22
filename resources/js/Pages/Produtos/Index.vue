<script setup>
import SiteLayout from '../../Layouts/SiteLayout.vue';
import CortinasDescription from "../../Components/CortinasDescription.vue";
import PersianasDescription from "../../Components/PersianasDescription.vue";
import AcessoriosDescription from "../../Components/AcessoriosDescription.vue";

defineOptions({
    layout: SiteLayout,
});
</script>

<template>
    <div>
        <CortinasDescription />
        <PersianasDescription />
        <AcessoriosDescription />
    </div>
</template>
