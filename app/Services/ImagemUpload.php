<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImagemUpload
{
    private const QUALIDADE = 85;

    /**
     * Converte a imagem enviada para WebP e grava no disco público.
     * Retorna o caminho relativo (ex.: "produtos/abc123.webp").
     */
    public function storeWebp(UploadedFile $arquivo, string $pasta): string
    {
        $binario = $this->paraWebp($arquivo);

        $caminho = trim($pasta, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($caminho, $binario);

        return $caminho;
    }

    public function paraWebp(UploadedFile $arquivo): string
    {
        $imagem = @imagecreatefromstring($arquivo->get());

        if (! $imagem) {
            throw ValidationException::withMessages([
                'arquivo' => 'Não foi possível ler a imagem enviada.',
            ]);
        }

        $imagem = $this->aplicarOrientacaoExif($imagem, $arquivo);

        imagepalettetotruecolor($imagem);
        imagealphablending($imagem, false);
        imagesavealpha($imagem, true);

        $tmp = tempnam(sys_get_temp_dir(), 'webp_');
        imagewebp($imagem, $tmp, self::QUALIDADE);
        imagedestroy($imagem);

        $binario = file_get_contents($tmp);
        @unlink($tmp);

        return $binario;
    }

    private function aplicarOrientacaoExif(\GdImage $imagem, UploadedFile $arquivo): \GdImage
    {
        if ($arquivo->getMimeType() !== 'image/jpeg') {
            return $imagem;
        }

        $exif = @exif_read_data($arquivo->getRealPath());
        $orientacao = $exif['Orientation'] ?? 1;

        return match ($orientacao) {
            2 => $this->flip($imagem, IMG_FLIP_HORIZONTAL),
            3 => imagerotate($imagem, 180, 0),
            4 => $this->flip($imagem, IMG_FLIP_VERTICAL),
            5 => $this->rotacionarFlip($imagem, -90, IMG_FLIP_HORIZONTAL),
            6 => imagerotate($imagem, -90, 0),
            7 => $this->rotacionarFlip($imagem, 90, IMG_FLIP_HORIZONTAL),
            8 => imagerotate($imagem, 90, 0),
            default => $imagem,
        };
    }

    private function flip(\GdImage $imagem, int $modo): \GdImage
    {
        imageflip($imagem, $modo);

        return $imagem;
    }

    private function rotacionarFlip(\GdImage $imagem, int $graus, int $modo): \GdImage
    {
        $rotacionada = imagerotate($imagem, $graus, 0);
        imagedestroy($imagem);
        imageflip($rotacionada, $modo);

        return $rotacionada;
    }
}
