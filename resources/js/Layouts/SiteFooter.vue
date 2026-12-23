<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { Clock, Facebook, Instagram, MapPin } from 'lucide-vue-next';

const anoAtual = new Date().getFullYear();
const { contact } = usePage().props;

const links = [
    { label: 'Início', href: '/' },
    { label: 'Produtos', href: '/produtos' },
    { label: 'Galeria', href: '/galeria' },
    { label: 'Cortinas', href: '/#cortinas' },
    { label: 'Persianas', href: '/#persianas' },
    { label: 'Modelos', href: '/#modelos' },
    { label: 'Sobre nós', href: '/#sobre' },
    { label: 'Contato', href: '/contato' },
];
</script>

<template>
    <footer class="bg-dark-vignette text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-12 sm:grid-cols-2 lg:grid-cols-4">

            <!-- Identidade da loja -->
            <div>
                <Link href="/" class="font-pacifico text-2xl text-white">
                    Costurart
                </Link>

                <p class="mt-4 max-w-xs text-sm leading-6 text-neutral-400">
                    Cortinas, persianas e acessórios para transformar
                    ambientes com conforto, elegância e personalidade.
                </p>
            </div>

            <!-- Navegação -->
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wider">
                    Navegação
                </h2>

                <ul class="mt-4 space-y-3">
                    <li v-for="link in links" :key="link.href">
                        <Link
                            :href="link.href"
                            class="text-sm text-neutral-400 transition-colors duration-200 hover:text-white"
                        >
                            {{ link.label }}
                        </Link>
                    </li>
                </ul>
            </div>

            <!-- Contato -->
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wider">
                    Entre em contato
                </h2>

                <div class="mt-4 space-y-3 text-sm text-neutral-400">
                    <p v-if="contact?.phone">Telefone: {{ contact.phone }}</p>
                    <p v-if="contact?.email">E-mail: {{ contact.email }}</p>
                    <a
                        v-if="contact?.address"
                        :href="contact.maps || undefined"
                        :target="contact.maps ? '_blank' : undefined"
                        :rel="contact.maps ? 'noopener noreferrer' : undefined"
                        class="flex items-start gap-2 transition-colors hover:text-white"
                    >
                        <MapPin :size="16" class="mt-0.5 shrink-0" aria-hidden="true" />
                        <span>{{ contact.address }}</span>
                    </a>
                    <div v-if="contact?.hours?.length" class="space-y-1">
                        <p
                            v-for="linha in contact.hours"
                            :key="linha"
                            class="flex items-start gap-2"
                        >
                            <Clock :size="16" class="mt-0.5 shrink-0" aria-hidden="true" />
                            <span>{{ linha }}</span>
                        </p>
                    </div>
                    <div v-if="contact?.instagram || contact?.facebook" class="flex gap-3 pt-1">
                        <a
                            v-if="contact.instagram"
                            :href="contact.instagram"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram da Costurart"
                            class="rounded-full border border-white/20 p-2 transition-colors hover:border-white/50 hover:text-white"
                        >
                            <Instagram :size="16" aria-hidden="true" />
                        </a>
                        <a
                            v-if="contact.facebook"
                            :href="contact.facebook"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook da Costurart"
                            class="rounded-full border border-white/20 p-2 transition-colors hover:border-white/50 hover:text-white"
                        >
                            <Facebook :size="16" aria-hidden="true" />
                        </a>
                    </div>
                </div>
            </div>

            <!-- Atendimento -->
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wider">
                    Atendimento
                </h2>

                <p class="mt-4 text-sm leading-6 text-neutral-400">
                    Entre em contato com nossa equipe e encontre
                    as melhores soluções para o seu ambiente.
                </p>

                <a
                    v-if="contact?.whatsapp"
                    :href="contact.whatsapp"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-5 inline-flex items-center rounded-md border border-white/30 px-4 py-2 text-sm font-medium transition-colors duration-200 hover:bg-white hover:text-neutral-950"
                >
                    Solicitar orçamento
                </a>
            </div>
        </div>

        <!-- Faixa inferior -->
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-5 text-xs text-neutral-500 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                    <p>
                        © {{ anoAtual }} Costurart. Todos os direitos reservados.
                    </p>
                    <Link
                        href="/politica-de-privacidade"
                        class="transition-colors duration-200 hover:text-neutral-300"
                    >
                        Política de privacidade
                    </Link>
                </div>

                <p>Feito com cuidado para o seu ambiente.</p>
            </div>
        </div>
    </footer>
</template>
