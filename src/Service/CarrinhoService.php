<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

final class CarrinhoService
{
    private const CHAVE = 'carrinho';

    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    /**
     * @return array<int, int> Produto ID => quantidade
     */
    public function itens(): array
    {
        return $this->requestStack->getSession()->get(self::CHAVE, []);
    }
}
