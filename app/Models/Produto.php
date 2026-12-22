<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['categoria_id', 'nome', 'slug', 'codigo', 'titulo', 'descricao', 'texto_adicional', 'ordem', 'ativo'])]
class Produto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produtos';

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function imagens(): HasMany
    {
        return $this->hasMany(ProdutoImagem::class, 'produto_id')->orderBy('ordem');
    }

    public function tecidos(): BelongsToMany
    {
        return $this->belongsToMany(Tecido::class, 'produto_tecido')->orderBy('ordem');
    }

    public function destaques(): HasMany
    {
        return $this->hasMany(ProdutoDestaque::class, 'produto_id')->orderBy('ordem');
    }

    public function ambientes(): HasMany
    {
        return $this->hasMany(ProdutoAmbiente::class, 'produto_id')->orderBy('ordem');
    }

    public function detalhes(): HasMany
    {
        return $this->hasMany(ProdutoDetalhe::class, 'produto_id')->orderBy('ordem');
    }
}
