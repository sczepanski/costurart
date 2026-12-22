<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['orcamento_id', 'tipo', 'altura', 'largura', 'ambiente', 'modelo', 'tecido', 'cor', 'quantidade'])]
class OrcamentoItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orcamento_itens';

    protected function casts(): array
    {
        return [
            'altura' => 'decimal:2',
            'largura' => 'decimal:2',
            'quantidade' => 'integer',
        ];
    }

    public function orcamento(): BelongsTo
    {
        return $this->belongsTo(Orcamento::class, 'orcamento_id');
    }
}
