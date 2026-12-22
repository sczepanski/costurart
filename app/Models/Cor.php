<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nome', 'ordem', 'ativo'])]
class Cor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cores';

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    public function tecidos(): BelongsToMany
    {
        return $this->belongsToMany(Tecido::class, 'tecido_cor');
    }
}
