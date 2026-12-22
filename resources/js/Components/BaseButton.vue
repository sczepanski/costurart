<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    variant: {
        type: String,
        default: 'solid',
        validator: (value) => ['solid', 'outline', 'glass'].includes(value),
    },
    color: {
        type: String,
        default: 'primary',
        validator: (value) => ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'].includes(value),
    },
    href: {
        type: String,
        default: null,
    },
    external: {
        type: Boolean,
        default: false,
    },
    type: {
        type: String,
        default: 'button',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    size: {
        type: String,
        default: 'lg',
        validator: (value) => ['lg', 'sm', 'xs'].includes(value),
    },
    rounded: {
        type: Boolean,
        default: false,
    },
});

const interno = computed(() => !!props.href && !props.external && props.href.startsWith('/'));

const colorStyles = computed(() => {
    if (props.variant !== 'solid') return {};
    return {
        '--button-color-600': `var(--color-${props.color}-600)`,
        '--button-color-700': `var(--color-${props.color}-700)`,
        '--button-color-900': `var(--color-${props.color}-900)`,
        '--button-shadow-color': `var(--color-${props.color}-600)`,
    };
});
</script>

<template>
    <!-- Renderiza Link do Inertia para rotas internas -->
    <Link
        v-if="href && interno"
        :href="href"
        :style="colorStyles"
        :class="[
        'inline-flex items-center justify-center gap-2 font-semibold cursor-pointer',
        'transition-all duration-300 ease-out active:scale-95',
        variant === 'solid'
            ? 'text-white button-solid hover:brightness-125 shadow-lg shadow-[var(--button-shadow-color)]/0 hover:shadow-lg hover:shadow-[var(--button-shadow-color)]/30'
            : variant === 'glass'
            ? 'text-white button-glass'
            : 'button-outline',
        {
            lg: 'px-6 py-3',
            sm: 'px-4 py-2 text-sm',
        }[size],
        rounded ? 'rounded-full' : 'rounded-xl',

    ]"
    >
        <slot/>
    </Link>

    <!-- Renderiza um link externo/âncora quando href é informado -->
    <a
        v-else-if="href"
        :href="href"
        :target="external ? '_blank' : undefined"
        :rel="external ? 'noopener noreferrer' : undefined"
        :style="colorStyles"
        :class="[
        'inline-flex items-center justify-center gap-2 font-semibold cursor-pointer',
        'transition-all duration-300 ease-out active:scale-95',
        variant === 'solid'
            ? 'text-white button-solid hover:brightness-125 shadow-lg shadow-[var(--button-shadow-color)]/0 hover:shadow-lg hover:shadow-[var(--button-shadow-color)]/30'
            : variant === 'glass'
            ? 'text-white button-glass'
            : 'button-outline',
        {
            lg: 'px-6 py-3',
            sm: 'px-4 py-2 text-sm',
        }[size],
        rounded ? 'rounded-full' : 'rounded-xl',

    ]"
    >
        <slot/>
    </a>

    <!-- Renderiza um botão quando não há href -->
    <button
        v-else
        :type="type"
        :disabled="disabled"
        :style="colorStyles"
        :class="[
            'inline-flex items-center justify-center gap-2 font-semibold cursor-pointer',
            'transition-all duration-300 ease-out active:scale-95',
            variant === 'solid'
                ? 'text-white button-solid hover:brightness-125 shadow-lg shadow-[var(--button-shadow-color)]/0 hover:shadow-lg hover:shadow-[var(--button-shadow-color)]/30'
                : variant === 'glass'
                ? 'text-white button-glass'
                : 'button-outline',
            {
                lg: 'px-6 py-3',
                sm: 'px-4 py-2 text-sm',
            }[size],
            rounded ? 'rounded-full' : 'rounded-xl',
        ]"
    >
        <slot/>
    </button>
</template>
