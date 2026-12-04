<?php

namespace App\Controller;

use App\Entity\Produto;
use App\Repository\CategoriaRepository;
use App\Repository\ProdutoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class AppController extends AbstractController
{
    #[Route('/', name: 'app_app')]
    public function index(
        CategoriaRepository $categoriaRepository,
        ProdutoRepository $produtoRepository,
        #[MapQueryParameter] ?int $categoria = null,
    ): Response {
        $categoriaSelecionada = null;

        if (null !== $categoria) {
            $categoriaSelecionada = $categoriaRepository->find($categoria);

            if (null === $categoriaSelecionada) {
                throw $this->createNotFoundException('Categoria não encontrada.');
            }
        }

        return $this->render('app/index.html.twig', [
            'categorias' => $categoriaRepository->findBy([], ['nome' => 'ASC']),
            'categoriaSelecionada' => $categoriaSelecionada,
            'produtos' => $produtoRepository->findByCategoria($categoriaSelecionada),
        ]);
    }

    #[Route('/app', name: 'app_painel', methods: ['GET'])]
    public function painel(): Response
    {
        return $this->redirectToRoute('app_produto_index');
    }

    #[Route('/produto/{id}', name: 'app_produto_detalhe', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detalhe(Produto $produto, Request $request): Response
    {
        $quantidadeNoCarrinho = (int) ($request->getSession()->get('carrinho', [])[$produto->getId()] ?? 0);

        return $this->render('app/produto_detalhe.html.twig', [
            'produto' => $produto,
            'quantidadeNoCarrinho' => $quantidadeNoCarrinho,
            'podeAdicionar' => $produto->isDisponivel() && $quantidadeNoCarrinho < $produto->getQuantidade(),
        ]);
    }
}
