<?php

namespace App\Enums;

enum StatusOrcamento: string
{
    case Novo = 'novo';
    case EmContato = 'em_contato';
    case Fechado = 'fechado';
    case Perdido = 'perdido';

    public function label(): string
    {
        return match ($this) {
            self::Novo => 'Novo',
            self::EmContato => 'Em contato',
            self::Fechado => 'Fechado',
            self::Perdido => 'Perdido',
        };
    }
}
