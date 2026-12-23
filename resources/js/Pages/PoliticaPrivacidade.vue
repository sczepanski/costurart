<script setup>
import SiteLayout from '../Layouts/SiteLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import { useContact } from '../composables/useContact.js';

defineOptions({
    layout: SiteLayout,
});

const { contact } = useContact();

const secoes = [
    {
        titulo: '1. Quem somos',
        paragrafos: [
            'A Costurart é uma loja de cortinas, persianas e acessórios para decoração. Este documento explica, de forma simples, quais dados pessoais coletamos, por que coletamos e quais são os seus direitos, em conformidade com a Lei Geral de Proteção de Dados (LGPD — Lei nº 13.709/2018).',
        ],
    },
    {
        titulo: '2. Dados que coletamos',
        paragrafos: [
            'Coletamos apenas os dados necessários para registrar e responder aos seus orçamentos e mensagens de contato:',
        ],
        itens: [
            'Nome',
            'Número de WhatsApp/telefone',
            'E-mail (opcional)',
            'Endereço ou cidade/CEP (opcional)',
            'Detalhes do orçamento: tipo de produto, medidas, ambiente, modelo, tecido, cor e quantidade',
        ],
    },
    {
        titulo: '3. Dados que NÃO coletamos',
        paragrafos: [
            'Para a sua tranquilidade, este site não solicita e não armazena:',
        ],
        itens: [
            'Dados de cartão de crédito ou qualquer informação de pagamento',
            'Nome da mãe',
            'Data de nascimento',
            'Documentos de identidade (RG, CPF)',
            'Dados sensíveis (saúde, religião, orientação política, etc.)',
        ],
    },
    {
        titulo: '4. Para que usamos seus dados',
        paragrafos: [
            'Seus dados são usados exclusivamente para:',
        ],
        itens: [
            'Registrar e gerenciar os orçamentos realizados com a empresa',
            'Entrar em contato com você para apresentar propostas e tirar dúvidas',
            'Melhorar nosso atendimento e catálogo de produtos',
        ],
    },
    {
        titulo: '5. Base legal',
        paragrafos: [
            'O tratamento dos seus dados ocorre com base no seu consentimento, manifestado ao enviar o formulário de contato ou orçamento, e na execução de procedimentos preliminares relacionados a uma possível contratação (art. 7º, incisos I e V, da LGPD).',
        ],
    },
    {
        titulo: '6. Compartilhamento',
        paragrafos: [
            'Não vendemos, alugamos ou compartilhamos seus dados com terceiros para fins comerciais. Seus dados ficam armazenados em nossa base interna e só são acessados pela equipe da Costurart para o atendimento do seu orçamento.',
        ],
    },
    {
        titulo: '7. Retenção',
        paragrafos: [
            'Mantemos seus dados apenas pelo tempo necessário para atender ao orçamento e cumprir obrigações legais. Orçamentos não contratados podem ser eliminados após o período de validade da proposta ou a pedido do titular.',
        ],
    },
    {
        titulo: '8. Seus direitos',
        paragrafos: [
            'Nos termos do art. 18 da LGPD, você pode, a qualquer momento:',
        ],
        itens: [
            'Confirmar a existência de tratamento dos seus dados',
            'Acessar seus dados',
            'Corrigir dados incompletos, inexatos ou desatualizados',
            'Solicitar a anonimização, bloqueio ou eliminação de dados desnecessários',
            'Revogar o consentimento e solicitar a eliminação dos dados',
        ],
        paragrafosDepois: [
            'Para exercer qualquer um desses direitos, basta entrar em contato pelos canais abaixo e informar seu pedido. Responderemos em prazo razoável.',
        ],
    },
    {
        titulo: '9. Segurança',
        paragrafos: [
            'Adotamos medidas técnicas e organizacionais para proteger seus dados contra acesso não autorizado, perda ou alteração. O acesso ao painel administrativo é restrito e protegido por autenticação.',
        ],
    },
    {
        titulo: '10. Cookies',
        paragrafos: [
            'Este site não utiliza cookies de rastreamento, publicidade ou analytics de terceiros. Utilizamos apenas o cookie de sessão necessário para o funcionamento do site.',
        ],
    },
    {
        titulo: '11. Alterações desta política',
        paragrafos: [
            'Esta política pode ser atualizada periodicamente. A versão vigente estará sempre disponível nesta página, com a data da última atualização indicada abaixo.',
        ],
    },
];

const canais = [];
if (contact?.whatsapp) canais.push(`WhatsApp: ${contact.whatsapp.replace(/^https?:\/\/[^/]+/, '')}`);
if (contact?.phone) canais.push(`Telefone: ${contact.phone}`);
if (contact?.email) canais.push(`E-mail: ${contact.email}`);
if (contact?.address) canais.push(`Endereço: ${contact.address}`);
(contact?.hours ?? []).forEach((linha) => canais.push(`Horário: ${linha}`));
if (contact?.instagram) canais.push('Instagram: instagram.com/costurartmafra');
if (contact?.facebook) canais.push('Facebook: facebook.com/costurartcortinasepersianas');
</script>

<template>
    <SeoHead
        title="Política de Privacidade — Costurart"
        description="Saiba como a Costurart coleta, usa e protege seus dados pessoais conforme a LGPD. Coletamos apenas nome, WhatsApp e dados do orçamento."
        path="/politica-de-privacidade"
    />

    <main class="bg-white">
        <div class="mx-auto max-w-3xl px-6 py-16 sm:py-20">
            <header class="border-b border-neutral-200 pb-8">
                <h1 class="text-3xl font-bold tracking-tight text-neutral-950 sm:text-4xl">
                    Política de Privacidade
                </h1>
                <p class="mt-3 text-sm text-neutral-500">
                    Última atualização: {{ new Date().toLocaleDateString('pt-BR') }}
                </p>
                <p class="mt-4 leading-7 text-neutral-600">
                    A Costurart valoriza a privacidade dos seus dados. Esta política
                    descreve como lidamos com as informações fornecidas por você
                    em nosso site.
                </p>
            </header>

            <div class="mt-10 space-y-10">
                <section v-for="secao in secoes" :key="secao.titulo">
                    <h2 class="text-lg font-semibold text-neutral-950">
                        {{ secao.titulo }}
                    </h2>

                    <div class="mt-3 space-y-3 leading-7 text-neutral-600">
                        <p v-for="(paragrafo, i) in secao.paragrafos" :key="`p-${i}`">
                            {{ paragrafo }}
                        </p>

                        <ul v-if="secao.itens" class="list-disc space-y-1.5 pl-6">
                            <li v-for="item in secao.itens" :key="item">
                                {{ item }}
                            </li>
                        </ul>

                        <p
                            v-for="(paragrafo, i) in secao.paragrafosDepois ?? []"
                            :key="`d-${i}`"
                        >
                            {{ paragrafo }}
                        </p>
                    </div>
                </section>

                <section
                    v-if="canais.length"
                    class="rounded-2xl border border-neutral-200 bg-neutral-50 p-6"
                >
                    <h2 class="text-lg font-semibold text-neutral-950">
                        Fale conosco
                    </h2>
                    <p class="mt-2 leading-7 text-neutral-600">
                        Para dúvidas sobre esta política ou para exercer seus
                        direitos como titular de dados, use um dos canais:
                    </p>
                    <ul class="mt-3 space-y-1.5 text-neutral-700">
                        <li v-for="canal in canais" :key="canal">{{ canal }}</li>
                    </ul>
                </section>
            </div>
        </div>
    </main>
</template>
