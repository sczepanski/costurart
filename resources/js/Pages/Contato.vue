<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Check, ChevronDown, Clock, Facebook, Instagram, Mail, MapPin, MessageCircle, Phone, Plus, Send, Share2, Trash2 } from 'lucide-vue-next';

import SiteLayout from '../Layouts/SiteLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import BaseButton from '../Components/BaseButton.vue';
import { useContact } from '../composables/useContact.js';
import { mascaraCepOuTexto } from '../composables/useMascara.js';

defineOptions({
    layout: SiteLayout,
});

const { contact, whatsappUrl } = useContact();

const props = defineProps({
    opcoes: {
        type: Object,
        default: () => ({ ambientes: [], tecidos: [], cores: [], tecidoCores: {}, modelos: {}, modeloTecido: {} }),
    },
    turnstileSiteKey: { type: String, default: '' },
});

const ambientes = props.opcoes.ambientes;
const tecidos = props.opcoes.tecidos;
const cores = props.opcoes.cores;
const tecidoCores = props.opcoes.tecidoCores;
const modelosPorTipo = props.opcoes.modelos;
const modeloTecido = props.opcoes.modeloTecido;

const tecidosDisponiveis = (janela) => {
    const doModelo = modeloTecido[janela.tipo]?.[janela.modelo];
    return doModelo?.length ? doModelo : tecidos;
};

const coresDisponiveis = (janela) => {
    const porTecido = tecidoCores[janela.tecido];
    return porTecido?.length ? porTecido : cores;
};

const trocarModelo = (janela) => {
    const validos = tecidosDisponiveis(janela);
    if (janela.tecido && !validos.includes(janela.tecido)) {
        janela.tecido = '';
        janela.cor = '';
    }
};

const trocarTecido = (janela) => {
    if (janela.cor && !coresDisponiveis(janela).includes(janela.cor)) {
        janela.cor = '';
    }
};

const modos = [
    { id: 'contato', label: 'Contato rápido' },
    { id: 'orcamento', label: 'Solicitar orçamento' },
];

const modo = ref('contato');

const contato = ref({
    nome: '',
    whatsapp: '',
    email: '',
    mensagem: '',
    website: '',
});

const novoItem = (aberto = false) => ({
    tipo: 'Cortina',
    altura: '',
    largura: '',
    ambiente: '',
    modelo: '',
    tecido: '',
    cor: '',
    quantidade: 1,
    aberto,
});

const orcamento = ref({
    nome: '',
    whatsapp: '',
    email: '',
    instalacao: '',
    prazo: '',
    endereco: '',
    observacoes: '',
    website: '',
});

const instalacoes = [
    'Teto',
    'Parede',
    'Residual (sem furo)',
    'Não sei / quero sugestão',
];

const prazos = [
    'O quanto antes',
    'Até 2 semanas',
    'Até 1 mês',
    'Sem pressa',
];

const itens = ref([novoItem(true)]);

// Rascunho do orçamento persistido no navegador
const CHAVE_RASCUNHO = 'costurart-orcamento-rascunho';
const CAMPOS_ITEM = ['altura', 'largura', 'ambiente', 'modelo', 'tecido', 'cor'];
const CAMPOS_CLIENTE = ['nome', 'whatsapp', 'email', 'instalacao', 'prazo', 'endereco', 'observacoes'];

const temConteudoOrcamento = () => {
    if (CAMPOS_CLIENTE.some((campo) => orcamento.value[campo])) return true;
    return itens.value.some((janela) =>
        CAMPOS_ITEM.some((campo) => janela[campo]) || quantidadeJanela(janela) > 1
    );
};

let rascunhoTimer;
watch([orcamento, itens], () => {
    clearTimeout(rascunhoTimer);
    rascunhoTimer = setTimeout(() => {
        if (!temConteudoOrcamento()) {
            localStorage.removeItem(CHAVE_RASCUNHO);
            return;
        }
        localStorage.setItem(CHAVE_RASCUNHO, JSON.stringify({
            orcamento: { ...orcamento.value, website: '' },
            itens: itens.value.map(({ aberto, ...janela }) => janela),
        }));
    }, 400);
}, { deep: true });

const restaurarRascunho = () => {
    try {
        const salvo = JSON.parse(localStorage.getItem(CHAVE_RASCUNHO) ?? 'null');
        if (!salvo) return;
        Object.assign(orcamento.value, salvo.orcamento ?? {});
        orcamento.value.website = '';
        if (Array.isArray(salvo.itens) && salvo.itens.length) {
            itens.value = salvo.itens.map((janela, index) => ({
                ...novoItem(false),
                ...janela,
                aberto: index === salvo.itens.length - 1,
            }));
        }
    } catch {
        localStorage.removeItem(CHAVE_RASCUNHO);
    }
};

const limparRascunho = () => localStorage.removeItem(CHAVE_RASCUNHO);

const params = new URLSearchParams(usePage().url.split('?')[1] ?? '');

const item = params.get('item');
if (item) {
    contato.value.mensagem = `Olá! Gostaria de saber mais sobre o acessório ${item}.`;
}

const tipoParam = params.get('tipo');
if (tipoParam && modelosPorTipo[tipoParam]) {
    modo.value = 'orcamento';
    itens.value[0].tipo = tipoParam;
    const modeloParam = params.get('modelo');
    if (modeloParam && modelosPorTipo[tipoParam].includes(modeloParam)) {
        itens.value[0].modelo = modeloParam;
    }
}

const inputClass = 'w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30';

const area = (janela) => {
    const altura = parseFloat(janela.altura);
    const largura = parseFloat(janela.largura);
    if (!altura || !largura) return null;
    return (altura * largura / 10000).toFixed(2).replace('.', ',');
};

const quantidadeJanela = (janela) => Math.max(1, Number(janela.quantidade) || 1);

const formatarWhatsApp = (valor) => {
    const d = valor.replace(/\D/g, '').slice(0, 11);
    if (d.length <= 2) return d ? `(${d}` : '';
    if (d.length <= 6) return `(${d.slice(0, 2)}) ${d.slice(2)}`;
    if (d.length <= 10) return `(${d.slice(0, 2)}) ${d.slice(2, 6)}-${d.slice(6)}`;
    return `(${d.slice(0, 2)}) ${d.slice(2, 7)}-${d.slice(7)}`;
};

const mascararWhatsApp = (evento, formulario) => {
    formulario.whatsapp = formatarWhatsApp(evento.target.value);
};

const areaTotal = (janela) => {
    const metros = parseFloat(area(janela)?.replace(',', '.'));
    if (!metros) return null;
    return (metros * quantidadeJanela(janela)).toFixed(2).replace('.', ',');
};

const adicionarItem = () => {
    itens.value.forEach((janela) => janela.aberto = false);
    itens.value.push(novoItem(true));
};

const confirmandoExclusao = ref(null);
let timeoutConfirmacao;

const pedirExclusao = (index) => {
    confirmandoExclusao.value = index;
    clearTimeout(timeoutConfirmacao);
    timeoutConfirmacao = setTimeout(() => confirmandoExclusao.value = null, 3000);
};

const confirmarExclusao = (index) => {
    clearTimeout(timeoutConfirmacao);
    confirmandoExclusao.value = null;
    removerItem(index);
};

const cancelarExclusao = () => {
    clearTimeout(timeoutConfirmacao);
    confirmandoExclusao.value = null;
};

const toggleItem = (janela) => {
    janela.aberto = !janela.aberto;
};

const expandirItens = () => itens.value.forEach((janela) => janela.aberto = true);

const resumoJanela = (janela) => {
    const partes = [janela.tipo];
    if (janela.altura && janela.largura) partes.push(`${janela.altura} × ${janela.largura} cm`);
    if (janela.ambiente) partes.push(janela.ambiente);
    if (janela.modelo) partes.push(janela.modelo);
    if (janela.tecido) partes.push(janela.tecido);
    if (janela.cor) partes.push(janela.cor);
    const quantidade = quantidadeJanela(janela);
    if (quantidade > 1) partes.push(`${quantidade} un.`);
    return partes.join(' · ');
};

const removerItem = (index) => {
    if (itens.value.length > 1) itens.value.splice(index, 1);
};

const aguardandoRetorno = ref(false);
const avisoRetorno = ref(false);
let avisoTimeout;

const mostrarAvisoRetorno = () => {
    avisoRetorno.value = true;
    clearTimeout(avisoTimeout);
    avisoTimeout = setTimeout(() => avisoRetorno.value = false, 5000);
};

const aoMudarVisibilidade = () => {
    if (document.visibilityState === 'visible' && aguardandoRetorno.value) {
        aguardandoRetorno.value = false;
        mostrarAvisoRetorno();
    }
};

const abrirWhatsApp = (mensagem) => {
    const url = whatsappUrl(mensagem);
    if (url) {
        window.open(url, '_blank', 'noopener');
        aguardandoRetorno.value = true;
    }
};

onMounted(() => {
    restaurarRascunho();
    carregarTurnstile();
    document.addEventListener('visibilitychange', aoMudarVisibilidade);
    window.addEventListener('focus', aoMudarVisibilidade);
});

onBeforeUnmount(() => {
    if (widgetTurnstile !== null && window.turnstile) {
        window.turnstile.remove(widgetTurnstile);
        widgetTurnstile = null;
    }
    document.removeEventListener('visibilitychange', aoMudarVisibilidade);
    window.removeEventListener('focus', aoMudarVisibilidade);
    clearTimeout(avisoTimeout);
});

const registrar = (url, dados, opcoes = {}) => {
    const { onSuccess, onError, ...resto } = opcoes;
    router.post(url, dados, {
        preserveState: true,
        preserveScroll: true,
        ...resto,
        onSuccess: (page) => {
            resetTurnstile();
            onSuccess?.(page);
        },
        onError: (errors) => {
            resetTurnstile();
            onError?.(errors);
        },
    });
};

// Cloudflare Turnstile (anti-spam) — widget único compartilhado entre os formulários
const turnstileToken = ref('');
const elTurnstile = ref(null);
const erros = computed(() => usePage().props.errors ?? {});
let widgetTurnstile = null;

const resetTurnstile = () => {
    turnstileToken.value = '';
    if (widgetTurnstile !== null && window.turnstile) {
        window.turnstile.reset(widgetTurnstile);
    }
};

const renderTurnstile = () => {
    if (!props.turnstileSiteKey || !window.turnstile || !elTurnstile.value) return;
    widgetTurnstile = window.turnstile.render(elTurnstile.value, {
        sitekey: props.turnstileSiteKey,
        appearance: 'interaction-only',
        callback: (token) => { turnstileToken.value = token; },
        'expired-callback': () => { turnstileToken.value = ''; },
        'error-callback': () => { turnstileToken.value = ''; },
    });
};

const carregarTurnstile = () => {
    if (!props.turnstileSiteKey) return;
    if (window.turnstile) {
        nextTick(renderTurnstile);
        return;
    }
    const script = document.createElement('script');
    script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    script.async = true;
    script.defer = true;
    script.onload = () => nextTick(renderTurnstile);
    document.head.appendChild(script);
};

const enviarContato = () => {
    registrar('/contato', { ...contato.value, 'cf-turnstile-response': turnstileToken.value });

    const linhas = [
        `Olá! Meu nome é ${contato.value.nome}.`,
        '',
        contato.value.mensagem,
        '',
        `WhatsApp: ${contato.value.whatsapp}`,
        contato.value.email ? `E-mail: ${contato.value.email}` : null,
    ].filter(Boolean).join('\n');

    abrirWhatsApp(linhas);
};

const enviarOrcamento = () => {
    registrar('/orcamento', {
        ...orcamento.value,
        'cf-turnstile-response': turnstileToken.value,
        itens: itens.value.map(({ aberto, ...janela }) => ({
            ...janela,
            quantidade: quantidadeJanela(janela),
        })),
    }, {
        onSuccess: limparRascunho,
    });

    let mensagem = `Olá! Gostaria de solicitar um orçamento.\n\nNome: ${orcamento.value.nome}\n`;

    itens.value.forEach((janela, index) => {
        mensagem += `\nItem ${index + 1} — ${janela.tipo}\n`;
        if (janela.altura && janela.largura) {
            mensagem += `Janela: ${janela.altura} x ${janela.largura} cm (≈ ${area(janela)} m²)\n`;
        }
        if (janela.ambiente) mensagem += `Ambiente: ${janela.ambiente}\n`;
        if (janela.modelo) mensagem += `Modelo: ${janela.modelo}\n`;
        if (janela.tecido) mensagem += `Tecido: ${janela.tecido}\n`;
        if (janela.cor) mensagem += `Cor: ${janela.cor}\n`;
        const quantidade = quantidadeJanela(janela);
        if (quantidade > 1) mensagem += `Quantidade: ${quantidade} unidades\n`;
    });

    if (orcamento.value.instalacao) mensagem += `\nInstalação: ${orcamento.value.instalacao}\n`;
    if (orcamento.value.prazo) mensagem += `Prazo desejado: ${orcamento.value.prazo}\n`;
    if (orcamento.value.endereco) mensagem += `Endereço/CEP: ${orcamento.value.endereco}\n`;
    if (orcamento.value.observacoes) {
        mensagem += `\nObservações: ${orcamento.value.observacoes}\n`;
    }

    mensagem += `\nWhatsApp: ${orcamento.value.whatsapp}`;
    if (orcamento.value.email) mensagem += `\nE-mail: ${orcamento.value.email}`;

    abrirWhatsApp(mensagem);
};
</script>

<template>
    <section class="px-6 py-20 md:py-28 bg-light">
        <SeoHead
            title="Contato — Costurart"
            description="Fale com a Costurart: tire dúvidas ou solicite um orçamento de cortinas, persianas e acessórios sob medida."
            path="/contato"
        />
        <div class="mx-auto max-w-7xl">
            <div class="text-center">
                <h1 class="text-4xl font-medium text-neutral-800">Fale com a gente</h1>
                <p class="mt-3 text-lg text-neutral-500">
                    Conte o que você precisa e retornamos o mais rápido possível.
                </p>
            </div>

            <div class="mt-14 flex flex-col lg:flex-row">
                <!-- Informações de contato -->
                <div
                    class="space-y-4 overflow-hidden transition-all duration-500 ease-in-out"
                    :class="modo === 'contato'
                        ? 'lg:w-2/5 lg:pr-10 opacity-100'
                        : 'max-lg:hidden lg:w-0 lg:pr-0 opacity-0 -translate-x-4'"
                >
                    <div class="rounded-2xl border border-neutral-200 bg-white p-6">
                        <h2 class="text-lg font-semibold text-neutral-800">Canais diretos</h2>

                        <ul class="mt-5 space-y-4 text-neutral-600">
                            <li v-if="contact?.whatsapp" class="flex items-center gap-3">
                                <MessageCircle :size="20" class="shrink-0 text-primary-600" aria-hidden="true" />
                                <div>
                                    <p class="text-sm text-neutral-400">WhatsApp</p>
                                    <a :href="contact.whatsapp" target="_blank" rel="noopener noreferrer" class="font-medium text-neutral-800 hover:text-primary-600">
                                        Chamar no WhatsApp
                                    </a>
                                </div>
                            </li>
                            <li v-if="contact?.phone" class="flex items-center gap-3">
                                <Phone :size="20" class="shrink-0 text-primary-600" aria-hidden="true" />
                                <div>
                                    <p class="text-sm text-neutral-400">Telefone</p>
                                    <a :href="`tel:${contact.phone.replace(/\D/g, '')}`" class="font-medium text-neutral-800 hover:text-primary-600">
                                        {{ contact.phone }}
                                    </a>
                                </div>
                            </li>
                            <li v-if="contact?.email" class="flex items-center gap-3">
                                <Mail :size="20" class="shrink-0 text-primary-600" aria-hidden="true" />
                                <div>
                                    <p class="text-sm text-neutral-400">E-mail</p>
                                    <a :href="`mailto:${contact.email}`" class="font-medium text-neutral-800 hover:text-primary-600">
                                        {{ contact.email }}
                                    </a>
                                </div>
                            </li>
                            <li v-if="contact?.address" class="flex items-center gap-3">
                                <MapPin :size="20" class="shrink-0 text-primary-600" aria-hidden="true" />
                                <div>
                                    <p class="text-sm text-neutral-400">Endereço</p>
                                    <a
                                        v-if="contact.maps"
                                        :href="contact.maps"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="font-medium text-neutral-800 hover:text-primary-600"
                                    >
                                        {{ contact.address }}
                                    </a>
                                    <p v-else class="font-medium text-neutral-800">{{ contact.address }}</p>
                                </div>
                            </li>
                            <li v-if="contact?.hours?.length" class="flex items-center gap-3">
                                <Clock :size="20" class="shrink-0 text-primary-600" aria-hidden="true" />
                                <div>
                                    <p class="text-sm text-neutral-400">Horário de atendimento</p>
                                    <p
                                        v-for="linha in contact.hours"
                                        :key="linha"
                                        class="font-medium text-neutral-800"
                                    >
                                        {{ linha }}
                                    </p>
                                </div>
                            </li>
                            <li v-if="contact?.instagram || contact?.facebook" class="flex items-center gap-3">
                                <Share2 :size="20" class="shrink-0 text-primary-600" aria-hidden="true" />
                                <div>
                                    <p class="text-sm text-neutral-400">Redes sociais</p>
                                    <div class="flex gap-2 pt-1">
                                        <a
                                            v-if="contact.instagram"
                                            :href="contact.instagram"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Instagram da Costurart"
                                            class="rounded-full border border-neutral-300 p-2 text-neutral-500 transition-colors hover:border-primary-500 hover:text-primary-600"
                                        >
                                            <Instagram :size="16" aria-hidden="true" />
                                        </a>
                                        <a
                                            v-if="contact.facebook"
                                            :href="contact.facebook"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Facebook da Costurart"
                                            class="rounded-full border border-neutral-300 p-2 text-neutral-500 transition-colors hover:border-primary-500 hover:text-primary-600"
                                        >
                                            <Facebook :size="16" aria-hidden="true" />
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <BaseButton :href="whatsappUrl()" variant="solid" size="lg" class="w-full">
                        <MessageCircle :size="18" aria-hidden="true" />
                        Falar agora no WhatsApp
                    </BaseButton>
                </div>

                <!-- Formulários -->
                <div class="min-w-0 flex-1 rounded-2xl border border-neutral-200 bg-white p-6 md:p-8">
                    <div class="inline-flex rounded-xl bg-neutral-100 p-1" role="tablist" aria-label="Tipo de contato">
                        <button
                            v-for="m in modos"
                            :key="m.id"
                            type="button"
                            role="tab"
                            :aria-selected="modo === m.id"
                            class="rounded-lg px-4 py-2 text-sm font-medium transition-colors cursor-pointer"
                            :class="modo === m.id ? 'bg-white text-primary-600 shadow-sm' : 'text-neutral-500 hover:text-neutral-700'"
                            @click="modo = m.id"
                        >
                            {{ m.label }}
                        </button>
                    </div>

                    <!-- Contato rápido -->
                    <form v-if="modo === 'contato'" class="mt-6" @submit.prevent="enviarContato">
                        <input v-model="contato.website" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute -left-[9999px] h-0 w-0 opacity-0">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contato-nome" class="mb-1.5 block text-sm font-medium text-neutral-700">Nome <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                <input id="contato-nome" v-model="contato.nome" type="text" required placeholder="Seu nome" :class="inputClass">
                            </div>
                            <div>
                                <label for="contato-whatsapp" class="mb-1.5 block text-sm font-medium text-neutral-700">WhatsApp <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                <input id="contato-whatsapp" :value="contato.whatsapp" type="tel" inputmode="numeric" maxlength="15" required placeholder="(47) 99999-9999" :class="inputClass" @input="mascararWhatsApp($event, contato)">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="contato-email" class="mb-1.5 block text-sm font-medium text-neutral-700">E-mail</label>
                                <input id="contato-email" v-model="contato.email" type="email" placeholder="voce@email.com" :class="inputClass">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="contato-mensagem" class="mb-1.5 block text-sm font-medium text-neutral-700">Mensagem <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                <textarea
                                    id="contato-mensagem"
                                    v-model="contato.mensagem"
                                    required
                                    rows="5"
                                    placeholder="Como podemos ajudar?"
                                    :class="inputClass"
                                ></textarea>
                            </div>
                        </div>

                        <BaseButton type="submit" variant="solid" size="lg" class="mt-6 w-full">
                            <Send :size="18" aria-hidden="true" />
                            Enviar pelo WhatsApp
                        </BaseButton>
                    </form>

                    <!-- Orçamento -->
                    <form v-else class="mt-6 space-y-4" @submit.prevent="enviarOrcamento">
                        <input v-model="orcamento.website" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute -left-[9999px] h-0 w-0 opacity-0">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="orc-nome" class="mb-1.5 block text-sm font-medium text-neutral-700">Nome <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                <input id="orc-nome" v-model="orcamento.nome" type="text" required placeholder="Seu nome" :class="inputClass">
                            </div>
                            <div>
                                <label for="orc-whatsapp" class="mb-1.5 block text-sm font-medium text-neutral-700">WhatsApp <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                <input id="orc-whatsapp" :value="orcamento.whatsapp" type="tel" inputmode="numeric" maxlength="15" required placeholder="(47) 99999-9999" :class="inputClass" @input="mascararWhatsApp($event, orcamento)">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="orc-email" class="mb-1.5 block text-sm font-medium text-neutral-700">E-mail</label>
                                <input id="orc-email" v-model="orcamento.email" type="email" placeholder="voce@email.com" :class="inputClass">
                            </div>
                        </div>

                        <div
                            v-for="(janela, index) in itens"
                            :key="index"
                            class="rounded-xl border border-neutral-200"
                        >
                            <div class="flex items-center gap-2 px-4 py-3 md:px-5">
                                <button
                                    type="button"
                                    class="flex min-w-0 flex-1 cursor-pointer items-center justify-between gap-3 text-left"
                                    :aria-expanded="janela.aberto"
                                    @click="toggleItem(janela)"
                                >
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold text-neutral-700">Janela {{ index + 1 }}</span>
                                        <span class="block truncate text-xs text-neutral-400">{{ resumoJanela(janela) }}</span>
                                    </span>
                                    <ChevronDown
                                        :size="18"
                                        class="shrink-0 cursor-pointer text-neutral-400 transition-transform duration-300"
                                        :class="janela.aberto ? 'rotate-180' : ''"
                                        aria-hidden="true"
                                    />
                                </button>
                                <div class="relative shrink-0">
                                    <button
                                        v-if="itens.length > 1"
                                        type="button"
                                        class="flex cursor-pointer items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-sm text-red-500 transition-colors hover:bg-red-100 hover:text-red-700"
                                        @click="pedirExclusao(index)"
                                    >
                                        <Trash2 :size="16" aria-hidden="true" />
                                        Remover
                                    </button>

                                    <Transition name="pop">
                                        <div
                                            v-if="confirmandoExclusao === index"
                                            class="absolute bottom-full right-0 z-30 mb-2 flex items-center gap-2 whitespace-nowrap rounded-xl border border-neutral-200 bg-neutral-100 px-3 py-2 shadow-lg"
                                        >
                                            <span class="text-xs font-medium text-neutral-700">Excluir janela {{ index + 1 }}?</span>
                                            <button
                                                type="button"
                                                class="cursor-pointer rounded-lg bg-red-500 px-2.5 py-1 text-xs font-semibold text-white transition-colors hover:bg-red-600"
                                                @click="confirmarExclusao(index)"
                                            >
                                                Sim
                                            </button>
                                            <button
                                                type="button"
                                                class="cursor-pointer rounded-lg bg-neutral-200 px-2.5 py-1 text-xs font-semibold text-neutral-600 transition-colors hover:bg-neutral-300"
                                                @click="cancelarExclusao"
                                            >
                                                Não
                                            </button>
                                        </div>
                                    </Transition>
                                </div>
                            </div>

                            <div
                                class="grid transition-all duration-300 ease-in-out"
                                :class="janela.aberto ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                            >
                                <div class="overflow-hidden">
                                    <div class="grid grid-cols-1 gap-4 border-t border-neutral-100 px-4 py-4 sm:grid-cols-2 md:px-5">
                                        <div>
                                            <label :for="`tipo-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Tipo <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                            <select :id="`tipo-${index}`" v-model="janela.tipo" :class="inputClass" @change="janela.modelo = ''; janela.tecido = ''; janela.cor = ''">
                                                <option>Cortina</option>
                                                <option>Persiana</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label :for="`ambiente-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Ambiente</label>
                                            <select :id="`ambiente-${index}`" v-model="janela.ambiente" :class="inputClass">
                                                <option value="" disabled>Selecione...</option>
                                                <option v-for="a in ambientes" :key="a" :value="a">{{ a }}</option>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-1 gap-4 sm:col-span-2 sm:grid-cols-3">
                                            <div>
                                                <label :for="`modelo-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Modelo</label>
                                                <select :id="`modelo-${index}`" v-model="janela.modelo" :class="inputClass" @change="trocarModelo(janela)">
                                                    <option value="" disabled>Selecione...</option>
                                                    <option v-for="m in modelosPorTipo[janela.tipo]" :key="m" :value="m">{{ m }}</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label :for="`tecido-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Tecido</label>
                                                <select :id="`tecido-${index}`" v-model="janela.tecido" :class="inputClass" @change="trocarTecido(janela)">
                                                    <option value="" disabled>Selecione...</option>
                                                    <option v-for="t in tecidosDisponiveis(janela)" :key="t" :value="t">{{ t }}</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label :for="`cor-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Cor</label>
                                                <select :id="`cor-${index}`" v-model="janela.cor" :class="inputClass">
                                                    <option value="" disabled>Selecione...</option>
                                                    <option v-for="c in coresDisponiveis(janela)" :key="c" :value="c">{{ c }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 gap-4 sm:col-span-2 sm:grid-cols-5">
                                            <div class="sm:col-span-2">
                                                <label :for="`altura-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Altura (cm) <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                                <input :id="`altura-${index}`" v-model="janela.altura" type="number" min="0" step="0.01" required placeholder="Ex.: 200" :class="inputClass">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label :for="`largura-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Largura (cm) <span class="text-neutral-400 font-normal">(obrigatório)</span></label>
                                                <input :id="`largura-${index}`" v-model="janela.largura" type="number" min="0" step="0.01" required placeholder="Ex.: 150" :class="inputClass">
                                            </div>
                                            <div>
                                                <label :for="`quantidade-${index}`" class="mb-1.5 block text-sm font-medium text-neutral-700">Qtd.</label>
                                                <input :id="`quantidade-${index}`" v-model.number="janela.quantidade" type="number" min="1" step="1" placeholder="1" :class="inputClass">
                                            </div>
                                        </div>
                                        <div class="flex items-end pb-1 text-sm text-neutral-500 sm:col-span-2">
                                            <span v-if="area(janela)">
                                                ≈ {{ area(janela) }} m²<template v-if="quantidadeJanela(janela) > 1">/un. · {{ areaTotal(janela) }} m² total</template>
                                            </span>
                                            <span v-else>Área calculada automaticamente</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-neutral-300 px-4 py-3 text-sm font-medium text-neutral-500 transition-colors hover:border-primary-600 hover:text-primary-600"
                            @click="adicionarItem"
                        >
                            <Plus :size="16" aria-hidden="true" />
                            Adicionar outra janela
                        </button>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label for="orc-instalacao" class="mb-1.5 block text-sm font-medium text-neutral-700">Instalação</label>
                                <select id="orc-instalacao" v-model="orcamento.instalacao" :class="inputClass">
                                    <option value="" disabled>Selecione...</option>
                                    <option v-for="i in instalacoes" :key="i" :value="i">{{ i }}</option>
                                </select>
                            </div>
                            <div>
                                <label for="orc-prazo" class="mb-1.5 block text-sm font-medium text-neutral-700">Prazo</label>
                                <select id="orc-prazo" v-model="orcamento.prazo" :class="inputClass">
                                    <option value="" disabled>Selecione...</option>
                                    <option v-for="p in prazos" :key="p" :value="p">{{ p }}</option>
                                </select>
                            </div>
                            <div>
                                <label for="orc-endereco" class="mb-1.5 block text-sm font-medium text-neutral-700">Endereço / CEP</label>
                                <input id="orc-endereco" :value="orcamento.endereco" type="text" placeholder="Cidade ou CEP" :class="inputClass" @input="mascaraCepOuTexto($event, orcamento, 'endereco')">
                            </div>
                        </div>

                        <div>
                            <label for="orc-observacoes" class="mb-1.5 block text-sm font-medium text-neutral-700">Observações</label>
                            <textarea
                                id="orc-observacoes"
                                v-model="orcamento.observacoes"
                                rows="3"
                                placeholder="Detalhes adicionais, dúvidas..."
                                :class="inputClass"
                            ></textarea>
                        </div>

                        <BaseButton type="submit" variant="solid" size="lg" class="w-full" @click="expandirItens">
                            <Send :size="18" aria-hidden="true" />
                            Solicitar orçamento pelo WhatsApp
                        </BaseButton>
                    </form>

                    <div v-if="turnstileSiteKey" class="mt-4">
                        <div ref="elTurnstile" class="flex justify-center"></div>
                        <p v-if="erros.turnstile" class="mt-2 text-center text-sm text-red-600">{{ erros.turnstile }}</p>
                    </div>

                    <p class="mt-3 text-center text-xs text-neutral-400">
                        Ao enviar, você será direcionado ao WhatsApp da loja com a mensagem pronta.
                    </p>
                </div>
            </div>
        </div>

        <Transition name="aviso">
            <div
                v-if="avisoRetorno"
                role="status"
                class="fixed inset-x-4 bottom-6 z-50 mx-auto flex w-fit max-w-md items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-neutral-800 shadow-xl"
            >
                <Check :size="20" class="shrink-0 text-emerald-600" aria-hidden="true" />
                <p class="text-sm">
                    Mensagem enviada! Agradecemos pelo contato. Retornaremos em breve pelo WhatsApp.
                </p>
            </div>
        </Transition>
    </section>
</template>

<style scoped>
.pop-enter-active,
.pop-leave-active {
    transition: opacity 200ms ease, transform 200ms cubic-bezier(0.21, 0.61, 0.36, 1);
    transform-origin: bottom right;
}

.pop-enter-from,
.pop-leave-to {
    opacity: 0;
    transform: scale(0.9) translateY(6px);
}

.aviso-enter-active,
.aviso-leave-active {
    transition: opacity 300ms ease, transform 300ms ease;
}

.aviso-enter-from,
.aviso-leave-to {
    opacity: 0;
    transform: translateY(12px);
}

@media (prefers-reduced-motion: reduce) {
    .pop-enter-active,
    .pop-leave-active,
    .aviso-enter-active,
    .aviso-leave-active {
        transition: none;
    }
}
</style>
