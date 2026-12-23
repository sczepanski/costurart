<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;

#[Fillable(['produto_id', 'caminho', 'alt', 'ordem'])]
class ProdutoImagem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produto_imagens';

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
        ];
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => $this->resolveUrl($this->caminho));
    }

    public static function resolveUrl(string $caminho): string
    {
        if (str_starts_with($caminho, '/') || str_starts_with($caminho, 'http')) {
            return $caminho;
        }

        return '/storage/'.$caminho;
    }

    public function arquivoExiste(): bool
    {
        $caminho = $this->caminho;

        if (str_starts_with($caminho, 'http')) {
            return true;
        }

        $relativo = ltrim($caminho, '/');

        if (str_starts_with($relativo, 'storage/') || str_starts_with($caminho, '/')) {
            return File::exists(public_path($relativo));
        }

        return File::exists(storage_path('app/public/'.$relativo));
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}
