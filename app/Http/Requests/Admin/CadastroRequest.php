<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CadastroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('item');

        return match ($this->route('tipo')) {
            'categorias' => [
                'nome' => ['required', 'string', 'max:255'],
                'slug' => ['nullable', 'string', 'max:255', Rule::unique('categorias', 'slug')->ignore($id)],
                'descricao' => ['nullable', 'string'],
                'ordem' => ['nullable', 'integer', 'min:0'],
                'ativo' => ['boolean'],
            ],
            'tecidos' => [
                'nome' => ['required', 'string', 'max:255'],
                'cores' => ['array'],
                'cores.*' => ['exists:cores,id'],
                'ordem' => ['nullable', 'integer', 'min:0'],
                'ativo' => ['boolean'],
            ],
            default => [
                'nome' => ['required', 'string', 'max:255'],
                'ordem' => ['nullable', 'integer', 'min:0'],
                'ativo' => ['boolean'],
            ],
        };
    }
}
