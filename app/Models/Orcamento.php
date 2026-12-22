<?php

namespace App\Models;

use App\Enums\StatusOrcamento;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nome', 'whatsapp', 'email', 'instalacao', 'prazo', 'endereco', 'observacoes', 'status'])]
class Orcamento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orcamentos';

    protected function casts(): array
    {
        return [
            'status' => StatusOrcamento::class,
        ];
    }

    public function itens(): HasMany
    {
        return $this->hasMany(OrcamentoItem::class, 'orcamento_id');
    }
}
