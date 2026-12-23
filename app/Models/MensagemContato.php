<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nome', 'whatsapp', 'email', 'mensagem', 'lida_em'])]
class MensagemContato extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mensagens_contato';

    protected function casts(): array
    {
        return [
            'lida_em' => 'datetime',
        ];
    }

    public function getLidaAttribute(): bool
    {
        return $this->lida_em !== null;
    }
}
