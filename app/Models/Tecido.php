<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nome', 'ordem', 'ativo'])]
class Tecido extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tecidos';

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'produto_tecido');
    }

    public function cores(): BelongsToMany
    {
        return $this->belongsToMany(Cor::class, 'tecido_cor')->orderBy('ordem');
    }
}
