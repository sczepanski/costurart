<script setup>
import {onBeforeUnmount, onMounted, ref, watch} from 'vue';
import {ChevronLeft, ChevronRight, Plus} from "lucide-vue-next";

const props = defineProps({
    images: {
        type: Array,
        required: true,
        validator: (value) => {
            return value.every(img => img.src && img.alt)
        }
    },
    // Segundos entre cada avanço. 0 = autoplay desligado
    autoplay: {
        type: Number,
        default: 0,
    },
    // Mostrar botão "ver detalhes" em cada imagem
    showDetailsButton: {
        type: Boolean,
        default: false,
    },
    // Texto do botão "ver detalhes"
    detailsButtonText: {
        type: String,
        default: 'Ver detalhes',
    },
    // Aspect ratio da imagem (formato Tailwind)
    aspectRatio: {
        type: String,
        default: 'aspect-4/5',
    },
    // Border radius (formato Tailwind)
    rounded: {
        type: String,
        default: 'rounded-2xl',
    },
});

const emit = defineEmits(['details-click']);

const carousel = ref(null);
const active = ref(0);

/* ---------- Posição / navegação ---------- */

function onScroll() {
    const el = carousel.value;
    if (!el) return;

    const slides = Array.from(el.children);
    if (!slides.length) return;

    // Fim do scroll: o último slide pode nunca alinhar à esquerda
    if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 2) {
        active.value = slides.length - 1;
        return;
    }

    const left = el.getBoundingClientRect().left;
    let closest = 0;
    let min = Infinity;

    slides.forEach((slide, i) => {
        const distance = Math.abs(slide.getBoundingClientRect().left - left);
        if (distance < min) {
            min = distance;
            closest = i;
        }
    });

    active.value = closest;
}

function goTo(index) {
    const el = carousel.value;
    if (!el) return;

    const slides = Array.from(el.children);
    const target = slides[Math.max(0, Math.min(index, slides.length - 1))];
    if (!target) return;

    const offset = target.getBoundingClientRect().left - el.getBoundingClientRect().left;
    el.scrollTo({left: el.scrollLeft + offset, behavior: 'smooth'});
}

// Navegação manual (setas e pontinhos): move e reinicia a contagem do autoplay
function go(index) {
    goTo(index);
    startAutoplay();
}

/* ---------- Autoplay ---------- */

let timer = null;
let hovering = false;

function stopAutoplay() {
    clearInterval(timer);
    timer = null;
}

function startAutoplay() {
    stopAutoplay();

    if (!props.autoplay || props.images.length < 2 || hovering) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    timer = setInterval(() => {
        const last = props.images.length - 1;
        goTo(active.value >= last ? 0 : active.value + 1);
    }, props.autoplay * 1000);
}

function onMouseEnter() {
    hovering = true;
    stopAutoplay();
}

function onMouseLeave() {
    hovering = false;
    startAutoplay();
}

/* ---------- Ciclo de vida ---------- */

onMounted(() => {
    onScroll();
    startAutoplay();
});

onBeforeUnmount(() => {
    stopAutoplay();
});

watch(() => [props.autoplay, props.images.length], startAutoplay);
</script>

<template>
    <div
        v-if="images.length"
        class="group relative"
        @mouseenter="onMouseEnter"
        @mouseleave="onMouseLeave"
        @focusin="stopAutoplay"
        @focusout="startAutoplay"
    >
        <div
            ref="carousel"
            class="flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth
                   [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
            aria-label="Galeria de imagens"
            @scroll.passive="onScroll"
            @touchstart.passive="stopAutoplay"
            @touchend.passive="startAutoplay"
        >
            <figure
                v-for="(image, index) in images"
                :key="image.src"
                class="relative w-full shrink-0 snap-start overflow-hidden"
                :class="rounded"
            >
                <img
                    :src="image.src"
                    :alt="image.alt"
                    draggable="false"
                    :class="[aspectRatio, 'w-full object-cover']"
                    loading="lazy"
                />

                <figcaption
                    v-if="image.caption"
                    class="dark-glass absolute inset-x-0 bottom-0 p-6 text-center font-medium text-white"
                >
                    {{ image.caption }}
                </figcaption>

                <button
                    v-if="showDetailsButton"
                    type="button"
                    class="dark-glass absolute flex items-center gap-2 right-2 top-2 cursor-pointer rounded-full text-white px-3 py-1.5 transition hover:scale-105"
                    @click="emit('details-click', image, index)"
                >
                    <span class="text-sm md:text-xs">
                        {{ detailsButtonText }}
                    </span>
                    <Plus :size="20" :stroke-width="2"/>
                </button>
            </figure>
        </div>

        <!-- Setas (só desktop, aparecem no hover) -->
        <template v-if="images.length > 1">
            <button
                type="button"
                aria-label="Imagem anterior"
                :disabled="active === 0"
                class="absolute left-3 top-1/2 hidden size-10 -translate-y-1/2 items-center justify-center rounded-full md:flex transition"
                :class="active === 0
                    ? 'pointer-events-none opacity-0'
                    : 'opacity-0 md:group-hover:opacity-100'"
                @click="goTo(active - 1)"
            >
                <ChevronLeft :size="32" :stroke-width="2" class="dark-glass cursor-pointer rounded-full p-1 text-white/80"/>
            </button>

            <button
                type="button"
                aria-label="Próxima imagem"
                :disabled="active === images.length - 1"
                class="absolute right-3 top-1/2 hidden size-10 -translate-y-1/2 items-center justify-center rounded-full md:flex transition"
                :class="active === images.length - 1
                    ? 'pointer-events-none opacity-0'
                    : 'opacity-0 md:group-hover:opacity-100'"
                @click="goTo(active + 1)"
            >
                <ChevronRight :size="32" :stroke-width="2" class="dark-glass cursor-pointer rounded-full p-1 text-white/80"/>
            </button>
        </template>

        <!-- Indicadores -->
        <div
            v-if="images.length > 1"
            class="mt-4 flex items-center justify-center gap-2"
        >
            <button
                v-for="(_, i) in images"
                :key="i"
                type="button"
                :aria-label="`Ir para imagem ${i + 1}`"
                :aria-current="active === i"
                class="h-2 rounded-full transition-all duration-300"
                :class="active === i
                    ? 'w-6 bg-neutral-800'
                    : 'w-2 bg-neutral-300 hover:bg-neutral-400'"
                @click="goTo(i)"
            />
        </div>
    </div>

    <!-- Estado temporário enquanto não houver imagens -->
    <div
        v-else
        class="flex aspect-4/5 items-center justify-center rounded-2xl bg-neutral-100 p-8 text-center text-neutral-500"
    >
        Sem imagens disponíveis.
    </div>
</template>
