<?php

namespace App\Http\Requests\Admin;

use App\Models\Produto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Produto|null $produto */
        $produto = $this->route('produto');

        return [
            'nome' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255',
                Rule::unique('produtos', 'slug')
                    ->where('categoria_id', $this->integer('categoria_id'))
                    ->ignore($produto?->id),
            ],
            'codigo' => ['nullable', 'string', 'max:50', Rule::unique('produtos', 'codigo')->ignore($produto?->id)],
            'titulo' => ['nullable', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'texto_adicional' => ['nullable', 'string'],
            'ordem' => ['nullable', 'integer', 'min:0'],
            'ativo' => ['boolean'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'tecidos' => ['array'],
            'tecidos.*' => ['exists:tecidos,id'],
            'imagens' => ['array'],
            'imagens.*.caminho' => ['nullable', 'string', 'max:500'],
            'imagens.*.arquivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'imagens.*.alt' => ['nullable', 'string', 'max:255'],
            'imagens.*.ordem' => ['nullable', 'integer', 'min:0'],
            'destaques' => ['array'],
            'destaques.*.rotulo' => ['required', 'string', 'max:255'],
            'destaques.*.icone' => ['nullable', 'string', 'max:100'],
            'destaques.*.ordem' => ['nullable', 'integer', 'min:0'],
            'ambientes' => ['array'],
            'ambientes.*.rotulo' => ['required', 'string', 'max:255'],
            'ambientes.*.icone' => ['nullable', 'string', 'max:100'],
            'ambientes.*.ordem' => ['nullable', 'integer', 'min:0'],
            'detalhes' => ['array'],
            'detalhes.*.texto' => ['required', 'string', 'max:500'],
            'detalhes.*.ordem' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($this->input('imagens', []) as $i => $imagem) {
                if (empty($imagem['caminho']) && ! $this->hasFile("imagens.{$i}.arquivo")) {
                    $validator->errors()->add('imagens', 'Cada imagem precisa de um caminho ou de um arquivo enviado.');
                    break;
                }
            }
        });
    }
}
