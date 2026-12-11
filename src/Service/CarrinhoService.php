<?php

namespace App\Service;

use App\Entity\Produto;
use App\Repository\ProdutoRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class CarrinhoService
{
    private const CHAVE = 'carrinho';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly ProdutoRepository $produtos,
    ) {
    }

    private function getSessao(): SessionInterface
    {
        return $this->requestStack->getSession();
    }

    /**
     * @return array<int, int> Produto ID => quantidade
     */
    public function itens(): array
    {
        return $this->getSessao()->get(self::CHAVE, []);
    }

    public function adicionar(int $id): void
    {
        $itens = $this->itens();

        $itens[$id] = ($itens[$id] ?? 0) + 1;

        $this->getSessao()->set(self::CHAVE, $itens);
    }

    public function diminuir(int $id): void
    {
        $itens = $this->itens();

        if (!isset($itens[$id])) {
            return;
        }

        if ($itens[$id] <= 1) {
            unset($itens[$id]);
        } else {
            --$itens[$id];
        }

        $this->getSessao()->set(self::CHAVE, $itens);
    }

    public function remover(int $id): void
    {
        $itens = $this->itens();

        unset($itens[$id]);

        $this->getSessao()->set(self::CHAVE, $itens);
    }

    public function limpar(): void
    {
        $this->getSessao()->remove(self::CHAVE);
    }

    /**
     * @return array{linhas: list<array{produto: Produto, quantidade: int, subtotal: float}>, total: float}
     */
    public function resumo(): array
    {
        $itens = $this->itens();
        $linhas = [];
        $total = 0.0;

        foreach ($this->produtos->findBy(['id' => array_keys($itens)]) as $produto) {
            $quantidade = $itens[$produto->getId()];
            $subtotal = round((float) $produto->getValor() * $quantidade, 2);

            $linhas[] = [
                'produto' => $produto,
                'quantidade' => $quantidade,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return ['linhas' => $linhas, 'total' => round($total, 2)];
    }
}
