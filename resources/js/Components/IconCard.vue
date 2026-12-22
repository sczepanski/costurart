<script setup>
import { h, computed } from 'vue';
import * as LucideIcons from 'lucide-vue-next';

const props = defineProps({
    icon: {
        type: String,
        required: true
    },
    label: {
        type: String,
        required: true
    },
    to: {
        type: String,
        default: null
    },
    iconSize: {
        type: Number,
        default: 24
    },
    strokeWidth: {
        type: Number,
        default: 1.8
    },
    cardSize: {
        type: String,
        default: 'h-24 w-24'
    },
    showArrow: {
        type: Boolean,
        default: true
    }
});

const emit = defineEmits(['click']);

const handleClick = () => {
    emit('click');
};

const iconComponent = computed(() => {
    return LucideIcons[props.icon] || LucideIcons.Circle;
});
</script>

<template>
    <component
        :is="to ? 'a' : 'div'"
        :href="to"
        @click="handleClick"
        class="group relative flex flex-col items-center justify-center gap-1.5 w-32 h-fit px-4 py-4 rounded-xl border border-primary-600/20 bg-white shadow-md shadow-primary-600/10 transition-all duration-200 ease-out hover:-translate-y-1 hover:border-primary-600 hover:shadow-lg hover:shadow-primary-600/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2"
        :class="cardSize"
    >
        <component
            :is="iconComponent"
            :size="iconSize"
            :stroke-width="strokeWidth"
            class="text-primary-600 transition-transform duration-200 group-hover:scale-110"
        />
        <span class="text-sm font-medium text-primary-600 text-center">{{ label }}</span>
    </component>
</template>
