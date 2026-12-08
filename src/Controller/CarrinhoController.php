<?php

namespace App\Controller;

use App\Entity\Produto;
use App\Repository\ProdutoRepository;
use App\Service\CarrinhoService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/carrinho')]
final class CarrinhoController extends AbstractController
{
    #[Route(name: 'app_carrinho_index', methods: ['GET'])]
    public function index(CarrinhoService $carrinho, ProdutoRepository $produtoRepository): Response
    {
        $itens = $carrinho->itens();
        $produtos = $produtoRepository->findBy(['id' => array_keys($itens)]);

        $linhas = [];
        $total = 0.0;

        foreach ($produtos as $produto) {
            $quantidade = $itens[$produto->getId()];
            $subtotal = round((float) $produto->getValor() * $quantidade, 2);

            $linhas[] = [
                'produto' => $produto,
                'quantidade' => $quantidade,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return $this->render('carrinho/index.html.twig', [
            'linhas' => $linhas,
            'total' => $total,
        ]);
    }

    #[Route('/adicionar/{id}', name: 'app_carrinho_adicionar', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function adicionar(Request $request, Produto $produto, CarrinhoService $carrinho): Response
    {
        if (!$this->isCsrfTokenValid('carrinho'.$produto->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $id = (int) $produto->getId();

        if ($produto->isEsgotado()) {
            $this->addFlash('danger', 'Este produto está esgotado.');
        } elseif (($carrinho->itens()[$id] ?? 0) >= ($produto->getQuantidade() ?? 0)) {
            $this->addFlash('danger', 'Não há mais unidades disponíveis.');
        } else {
            $carrinho->adicionar($id);
            $this->addFlash('success', $produto->getNome().' adicionado ao carrinho.');
        }

        return $this->redirectToRoute('app_produto_detalhe', ['id' => $id], Response::HTTP_SEE_OTHER);
    }
}
