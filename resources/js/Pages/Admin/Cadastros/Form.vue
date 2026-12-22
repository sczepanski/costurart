<script setup>
import { computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import { mascaraSlug } from '../../../composables/useMascara';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    tipo: { type: String, required: true },
    titulo: { type: String, required: true },
    singular: { type: String, required: true },
    genero: { type: String, required: true },
    campos: { type: Array, required: true },
    item: { type: Object, default: null },
    opcoes: { type: Object, default: () => ({}) },
    ordemPadrao: { type: Number, default: null },
});

const editando = computed(() => !!props.item);
const base = `/admin/cadastros/${props.tipo}`;

const valorInicial = (campo) => {
    if (props.item) {
        return props.item[campo.name] ?? (campo.type === 'checkbox' ? false : campo.type === 'chips' ? [] : '');
    }
    if (campo.name === 'ordem') return props.ordemPadrao ?? 0;
    if (campo.type === 'checkbox') return true;
    if (campo.type === 'chips') return [];
    return '';
};

const form = useForm(
    Object.fromEntries(props.campos.map((c) => [c.name, valorInicial(c)])),
);

const inputClass = 'w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition-colors focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-600/30';
const labelClass = 'mb-1.5 block text-sm font-medium text-neutral-700';

const alternarOpcao = (campo, id) => {
    const i = form[campo.name].indexOf(id);
    i === -1 ? form[campo.name].push(id) : form[campo.name].splice(i, 1);
};

const submit = () => {
    const opcoes = { preserveScroll: true };
    editando.value
        ? form.put(`${base}/${props.item.id}`, opcoes)
        : form.post(base, opcoes);
};
</script>

<template>
    <div class="mx-auto max-w-2xl">
        <Link :href="base" class="inline-flex items-center gap-1.5 text-sm text-neutral-500 transition-colors hover:text-primary-600">
            <ArrowLeft :size="16" aria-hidden="true" /> Voltar para {{ titulo.toLowerCase() }}
        </Link>

        <h1 class="mt-3 text-2xl font-semibold text-neutral-800">
            {{ editando ? `Editar ${singular}: ${item.nome}` : `${genero === 'f' ? 'Nova' : 'Novo'} ${singular}` }}
        </h1>

        <form class="mt-6 rounded-2xl border border-neutral-200 bg-white p-6" @submit.prevent="submit">
            <div class="grid gap-4 sm:grid-cols-2">
                <div
                    v-for="campo in campos"
                    :key="campo.name"
                    :class="['textarea', 'chips'].includes(campo.type) ? 'sm:col-span-2' : ''"
                >
                    <label :for="campo.name" :class="labelClass">
                        {{ campo.label }}
                        <span v-if="campo.obrigatorio" class="font-normal text-neutral-400">(obrigatório)</span>
                    </label>

                    <input
                        v-if="campo.type === 'slug'"
                        :id="campo.name"
                        :value="form[campo.name]"
                        type="text"
                        :class="inputClass"
                        :placeholder="campo.placeholder"
                        :required="!!campo.obrigatorio"
                        @input="form[campo.name] = mascaraSlug($event.target.value)"
                    >
                    <input
                        v-else-if="['text', 'number'].includes(campo.type)"
                        :id="campo.name"
                        v-model="form[campo.name]"
                        :type="campo.type"
                        min="0"
                        :required="!!campo.obrigatorio"
                        :class="inputClass"
                        :placeholder="campo.placeholder"
                    >
                    <textarea
                        v-else-if="campo.type === 'textarea'"
                        :id="campo.name"
                        v-model="form[campo.name]"
                        rows="3"
                        :class="inputClass"
                    />
                    <div v-else-if="campo.type === 'chips'" class="flex flex-wrap gap-2">
                        <label
                            v-for="opcao in opcoes[campo.opcoes] ?? []"
                            :key="opcao.id"
                            class="cursor-pointer rounded-full border px-3.5 py-1.5 text-sm transition"
                            :class="form[campo.name].includes(opcao.id)
                                ? 'border-primary-600 bg-primary-50 font-medium text-primary-700'
                                : 'border-neutral-300 text-neutral-600 transition-colors hover:border-primary-400'"
                        >
                            <input
                                type="checkbox"
                                class="sr-only"
                                :checked="form[campo.name].includes(opcao.id)"
                                @change="alternarOpcao(campo, opcao.id)"
                            >
                            {{ opcao.nome }}
                        </label>
                        <p v-if="!(opcoes[campo.opcoes] ?? []).length" class="text-sm text-neutral-400">
                            Nenhuma opção disponível.
                        </p>
                    </div>
                    <div v-else-if="campo.type === 'checkbox'" class="flex items-center gap-2 pt-1.5">
                        <input
                            :id="campo.name"
                            v-model="form[campo.name]"
                            type="checkbox"
                            class="h-4 w-4 rounded border-neutral-300 text-primary-600 transition-colors focus:ring-primary-600"
                        >
                        <label :for="campo.name" class="cursor-pointer text-sm text-neutral-600">Sim</label>
                    </div>

                    <p v-if="form.errors[campo.name]" class="mt-1 text-xs text-red-600">{{ form.errors[campo.name] }}</p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <Link :href="base" class="rounded-xl border border-neutral-300 px-5 py-2.5 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-50">
                    Cancelar
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="cursor-pointer rounded-xl bg-primary-600 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary-700 disabled:opacity-60"
                >
                    {{ editando ? 'Salvar alterações' : `Criar ${singular}` }}
                </button>
            </div>
        </form>
    </div>
</template>
