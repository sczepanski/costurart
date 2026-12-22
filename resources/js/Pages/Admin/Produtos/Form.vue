<script setup>
import { computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import { ArrowLeft, Image as ImageIcon, Plus, Upload } from 'lucide-vue-next';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import IconePicker from '../../../Components/IconePicker.vue';
import ConfirmarBotao from '../../../Components/ConfirmarBotao.vue';
import { mascaraSlug } from '../../../composables/useMascara';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    produto: { type: Object, default: null },
    ordemPadrao: { type: Number, default: null },
    opcoes: { type: Object, required: true },
});

const editando = computed(() => !!props.produto);

const form = useForm({
    nome: props.produto?.nome ?? '',
    slug: props.produto?.slug ?? '',
    codigo: props.produto?.codigo ?? '',
    titulo: props.produto?.titulo ?? '',
    descricao: props.produto?.descricao ?? '',
    texto_adicional: props.produto?.texto_adicional ?? '',
    ordem: props.produto?.ordem ?? props.ordemPadrao ?? 0,
    ativo: props.produto?.ativo ?? true,
    categoria_id: props.produto?.categoria_id ?? '',
    tecidos: props.produto?.tecidos ?? [],
    imagens: props.produto?.imagens ?? [],
    destaques: props.produto?.destaques ?? [],
    ambientes: props.produto?.ambientes ?? [],
    detalhes: props.produto?.detalhes ?? [],
});

const inputClass = 'w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30';
const labelClass = 'mb-1.5 block text-sm font-medium text-neutral-700';
const erro = (campo) => form.errors[campo] ? { 'aria-invalid': 'true' } : {};

const alternarTecido = (id) => {
    const i = form.tecidos.indexOf(id);
    i === -1 ? form.tecidos.push(id) : form.tecidos.splice(i, 1);
};

const novaLinha = (campos) => Object.fromEntries(campos.map((c) => [c, '']));

const adicionar = (colecao, campos) => form[colecao].push(novaLinha(campos));
const remover = (colecao, index) => form[colecao].splice(index, 1);

const previewImagem = (img) => {
    if (img.preview) return img.preview;
    if (!img.caminho) return null;
    return img.caminho.startsWith('/') || img.caminho.startsWith('http') ? img.caminho : `/storage/${img.caminho}`;
};

const selecionarImagem = (i, event) => {
    const arquivo = event.target.files[0];
    if (!arquivo) return;
    form.imagens[i].arquivo = arquivo;
    form.imagens[i].preview = URL.createObjectURL(arquivo);
    event.target.value = '';
};

const submit = () => {
    const opcoes = { preserveScroll: true };
    editando.value
        ? form.put(`/admin/produtos/${props.produto.id}`, opcoes)
        : form.post('/admin/produtos', opcoes);
};
</script>

<template>
    <div class="mx-auto max-w-4xl">
        <Link href="/admin/produtos" class="inline-flex items-center gap-1.5 text-sm text-neutral-500 transition-colors hover:text-primary-600">
            <ArrowLeft :size="16" aria-hidden="true" /> Voltar para produtos
        </Link>

        <h1 class="mt-3 text-2xl font-semibold text-neutral-800">
            {{ editando ? `Editar: ${produto.nome}` : 'Novo produto' }}
        </h1>

        <form class="mt-6 space-y-6" @submit.prevent="submit">
            <!-- Dados básicos -->
            <section class="rounded-2xl border border-neutral-200 bg-white p-6">
                <h2 class="text-base font-semibold text-neutral-800">Dados básicos</h2>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="nome" :class="labelClass">Nome <span class="font-normal text-neutral-400">(obrigatório)</span></label>
                        <input id="nome" v-model="form.nome" type="text" required :class="inputClass" placeholder="Ex.: Prega">
                        <p v-if="form.errors.nome" class="mt-1 text-sm text-red-600">{{ form.errors.nome }}</p>
                    </div>

                    <div>
                        <label for="slug" :class="labelClass">Slug</label>
                        <input
                            id="slug"
                            :value="form.slug"
                            type="text"
                            :class="inputClass"
                            placeholder="Deixe vazio para gerar automaticamente"
                            @input="form.slug = mascaraSlug($event.target.value)"
                        >
                        <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label for="codigo" :class="labelClass">Código</label>
                        <input id="codigo" v-model="form.codigo" type="text" :class="inputClass" placeholder="Ex.: PRD-001">
                        <p v-if="form.errors.codigo" class="mt-1 text-sm text-red-600">{{ form.errors.codigo }}</p>
                    </div>

                    <div>
                        <label for="titulo" :class="labelClass">Título</label>
                        <input id="titulo" v-model="form.titulo" type="text" :class="inputClass" placeholder="Ex.: Prega Macho">
                        <p v-if="form.errors.titulo" class="mt-1 text-sm text-red-600">{{ form.errors.titulo }}</p>
                    </div>

                    <div>
                        <label for="categoria" :class="labelClass">Categoria <span class="font-normal text-neutral-400">(obrigatório)</span></label>
                        <select id="categoria" v-model="form.categoria_id" required :class="inputClass">
                            <option value="" disabled>Selecione...</option>
                            <option v-for="c in opcoes.categorias" :key="c.id" :value="c.id">{{ c.nome }}</option>
                        </select>
                        <p v-if="form.errors.categoria_id" class="mt-1 text-sm text-red-600">{{ form.errors.categoria_id }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="ordem" :class="labelClass">Ordem</label>
                            <input id="ordem" v-model.number="form.ordem" type="number" min="0" :class="inputClass">
                        </div>
                        <div class="flex items-end pb-1">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-neutral-700">
                                <input v-model="form.ativo" type="checkbox" class="rounded border-neutral-300 text-primary-600 focus:ring-primary-600/30">
                                Ativo
                            </label>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Textos -->
            <section class="rounded-2xl border border-neutral-200 bg-white p-6">
                <h2 class="text-base font-semibold text-neutral-800">Textos</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <label for="descricao" :class="labelClass">Descrição</label>
                        <textarea id="descricao" v-model="form.descricao" rows="3" :class="inputClass" />
                    </div>
                    <div>
                        <label for="texto_adicional" :class="labelClass">Texto adicional</label>
                        <textarea id="texto_adicional" v-model="form.texto_adicional" rows="3" :class="inputClass" />
                    </div>
                </div>
            </section>

            <!-- Tecidos -->
            <section class="rounded-2xl border border-neutral-200 bg-white p-6">
                <h2 class="text-base font-semibold text-neutral-800">Tecido disponíveis</h2>
                <p class="mt-1 text-xs text-neutral-400">Marque os tecidos que este modelo aceita. Usado no filtro do orçamento.</p>

                <div class="mt-4 flex flex-wrap gap-2">
                    <label
                        v-for="tecido in opcoes.tecidos"
                        :key="tecido.id"
                        class="cursor-pointer rounded-full border px-3.5 py-1.5 text-sm transition"
                        :class="form.tecidos.includes(tecido.id)
                            ? 'border-primary-600 bg-primary-50 font-medium text-primary-700'
                            : 'border-neutral-300 text-neutral-600 transition-colors hover:border-primary-400'"
                    >
                        <input
                            type="checkbox"
                            class="sr-only"
                            :checked="form.tecidos.includes(tecido.id)"
                            @change="alternarTecido(tecido.id)"
                        >
                        {{ tecido.nome }}
                    </label>
                </div>
            </section>

            <!-- Imagens -->
            <section class="rounded-2xl border border-neutral-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-neutral-800">Imagens</h2>
                        <p class="mt-1 text-xs text-neutral-400">Envie o arquivo ou informe o caminho público (ex.: /images/modelos/prega.jpg)</p>
                    </div>
                    <button type="button" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium text-neutral-700 transition-colors hover:border-primary-400 hover:text-primary-600" @click="adicionar('imagens', ['caminho', 'alt', 'ordem', 'arquivo', 'preview'])">
                        <Plus :size="15" aria-hidden="true" /> Adicionar
                    </button>
                </div>

                <div v-if="form.errors.imagens" class="mt-2 text-sm text-red-600">{{ form.errors.imagens }}</div>

                <div class="mt-4 space-y-3">
                    <div v-for="(img, i) in form.imagens" :key="i" class="grid grid-cols-[3rem_minmax(0,1fr)_minmax(0,1fr)_5rem_auto_auto] items-center gap-2">
                        <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg border border-neutral-200 bg-neutral-50">
                            <img v-if="previewImagem(img)" :src="previewImagem(img)" :alt="img.alt || 'Pré-visualização'" class="h-full w-full object-cover">
                            <ImageIcon v-else :size="18" class="text-neutral-300" aria-hidden="true" />
                        </div>
                        <input v-model="img.caminho" type="text" :class="inputClass" placeholder="/images/...">
                        <input v-model="img.alt" type="text" :class="inputClass" placeholder="Texto alternativo">
                        <input v-model.number="img.ordem" type="number" min="0" :class="inputClass" placeholder="Ordem">
                        <label
                            class="flex cursor-pointer items-center justify-center rounded-lg border border-neutral-300 p-2 text-neutral-500 transition-colors hover:border-primary-400 hover:text-primary-600"
                            :title="img.arquivo ? img.arquivo.name : 'Enviar imagem'"
                        >
                            <input type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="selecionarImagem(i, $event)">
                            <Upload :size="16" aria-hidden="true" />
                        </label>
                        <ConfirmarBotao :texto="`Excluir imagem ${i + 1}?`" @confirmar="remover('imagens', i)" />
                    </div>
                    <p v-if="!form.imagens.length" class="text-sm text-neutral-400">Nenhuma imagem.</p>
                </div>
            </section>

            <!-- Destaques e Ambientes -->
            <section class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-neutral-200 bg-white p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-semibold text-neutral-800">Diferenciais</h2>
                        <button type="button" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium text-neutral-700 transition-colors hover:border-primary-400 hover:text-primary-600" @click="adicionar('destaques', ['rotulo', 'icone', 'ordem'])">
                            <Plus :size="15" aria-hidden="true" /> Adicionar
                        </button>
                    </div>

                    <div class="mt-4 space-y-3">
                        <div v-for="(d, i) in form.destaques" :key="i" class="space-y-2 rounded-xl border border-neutral-100 p-3">
                            <div class="flex items-center gap-2">
                                <input v-model="d.rotulo" type="text" :class="[inputClass, 'min-w-0 flex-1']" placeholder="Rótulo (obrigatório)">
                                <ConfirmarBotao :texto="`Excluir diferencial ${i + 1}?`" @confirmar="remover('destaques', i)" />
                            </div>
                            <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_6rem]">
                                <IconePicker v-model="d.icone" :icones="opcoes.icones" />
                                <input v-model.number="d.ordem" type="number" min="0" :class="inputClass" placeholder="Ordem">
                            </div>
                        </div>
                        <p v-if="!form.destaques.length" class="text-sm text-neutral-400">Nenhum diferencial.</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-semibold text-neutral-800">Ambientes</h2>
                        <button type="button" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium text-neutral-700 transition-colors hover:border-primary-400 hover:text-primary-600" @click="adicionar('ambientes', ['rotulo', 'icone', 'ordem'])">
                            <Plus :size="15" aria-hidden="true" /> Adicionar
                        </button>
                    </div>

                    <div class="mt-4 space-y-3">
                        <div v-for="(a, i) in form.ambientes" :key="i" class="space-y-2 rounded-xl border border-neutral-100 p-3">
                            <div class="flex items-center gap-2">
                                <input v-model="a.rotulo" type="text" :class="[inputClass, 'min-w-0 flex-1']" placeholder="Rótulo (obrigatório)">
                                <ConfirmarBotao :texto="`Excluir ambiente ${i + 1}?`" @confirmar="remover('ambientes', i)" />
                            </div>
                            <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_6rem]">
                                <IconePicker v-model="a.icone" :icones="opcoes.icones" />
                                <input v-model.number="a.ordem" type="number" min="0" :class="inputClass" placeholder="Ordem">
                            </div>
                        </div>
                        <p v-if="!form.ambientes.length" class="text-sm text-neutral-400">Nenhum ambiente.</p>
                    </div>
                </div>
            </section>

            <!-- Detalhes (acessórios) -->
            <section class="rounded-2xl border border-neutral-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-neutral-800">Detalhes</h2>
                        <p class="mt-1 text-xs text-neutral-400">Itens de lista (usado principalmente em acessórios)</p>
                    </div>
                    <button type="button" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium text-neutral-700 transition-colors hover:border-primary-400 hover:text-primary-600" @click="adicionar('detalhes', ['texto', 'ordem'])">
                        <Plus :size="15" aria-hidden="true" /> Adicionar
                    </button>
                </div>

                <div class="mt-4 space-y-3">
                    <div v-for="(d, i) in form.detalhes" :key="i" class="flex items-center gap-2">
                        <input v-model="d.texto" type="text" :class="[inputClass, 'min-w-0 flex-1']" placeholder="Texto (obrigatório)">
                        <input v-model.number="d.ordem" type="number" min="0" class="w-24 shrink-0 rounded-xl border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30" placeholder="Ordem">
                        <ConfirmarBotao :texto="`Excluir detalhe ${i + 1}?`" @confirmar="remover('detalhes', i)" />
                    </div>
                    <p v-if="!form.detalhes.length" class="text-sm text-neutral-400">Nenhum detalhe.</p>
                </div>
            </section>

            <!-- Ações -->
            <div class="flex items-center justify-end gap-3">
                <Link href="/admin/produtos" class="rounded-xl border border-neutral-300 px-5 py-2.5 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-50">
                    Cancelar
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="cursor-pointer rounded-xl bg-primary-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-700 disabled:opacity-60"
                >
                    {{ editando ? 'Salvar alterações' : 'Criar produto' }}
                </button>
            </div>
        </form>
    </div>
</template>
