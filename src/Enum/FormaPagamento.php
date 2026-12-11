<?php

namespace App\Enum;

enum FormaPagamento: string
{
    case PIX = 'pix';
    case CARTAO = 'cartao';
    case BOLETO = 'boleto';

    public function label(): string
    {
        return match ($this) {
            self::PIX => 'Pix',
            self::CARTAO => 'Cartão de crédito',
            self::BOLETO => 'Boleto',
        };
    }
}
