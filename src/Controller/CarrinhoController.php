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

        if ($this->tentarAdicionar($produto, $carrinho)) {
            $this->addFlash('success', $produto->getNome().' adicionado ao carrinho.');
        }

        return $this->redirectToRoute('app_produto_detalhe', ['id' => $produto->getId()], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/aumentar', name: 'app_carrinho_aumentar', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function aumentar(Request $request, Produto $produto, CarrinhoService $carrinho): Response
    {
        if (!$this->isCsrfTokenValid(
            'carrinho_aumentar'.$produto->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        if ($this->tentarAdicionar($produto, $carrinho)) {
            $this->addFlash('success', 'Quantidade atualizada.');
        }

        return $this->redirectToRoute('app_carrinho_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/diminuir', name: 'app_carrinho_diminuir', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function diminuir(Request $request, int $id, CarrinhoService $carrinho): Response
    {
        if (!$this->isCsrfTokenValid(
            'carrinho_diminuir'.$id,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        $carrinho->diminuir($id);
        $this->addFlash('success', 'Quantidade atualizada.');

        return $this->redirectToRoute('app_carrinho_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/remover', name: 'app_carrinho_remover', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function remover(Request $request, int $id, CarrinhoService $carrinho): Response
    {
        if (!$this->isCsrfTokenValid(
            'carrinho_remover'.$id,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        $carrinho->remover($id);
        $this->addFlash('success', 'Item removido do carrinho.');

        return $this->redirectToRoute('app_carrinho_index', [], Response::HTTP_SEE_OTHER);
    }

    private function tentarAdicionar(Produto $produto, CarrinhoService $carrinho): bool
    {
        if ($produto->isEsgotado()) {
            $this->addFlash('danger', 'Este produto está esgotado.');

            return false;
        }

        $id = (int) $produto->getId();

        if (($carrinho->itens()[$id] ?? 0) >= ($produto->getQuantidade() ?? 0)) {
            $this->addFlash('danger', 'Não há mais unidades disponíveis em estoque.');

            return false;
        }

        $carrinho->adicionar($id);

        return true;
    }
}
