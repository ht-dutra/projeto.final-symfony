<?php

namespace App\Controller;

use App\Entity\Produto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/carrinho')]
final class CarrinhoController extends AbstractController
{
    #[Route('/adicionar/{id}', name: 'app_carrinho_adicionar', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function adicionar(Request $request, Produto $produto): Response
    {
        if (!$this->isCsrfTokenValid('carrinho'.$produto->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $id = (int) $produto->getId();

        if ($produto->isEsgotado()) {
            $this->addFlash('danger', 'Este produto está esgotado.');

            return $this->redirectToRoute('app_produto_detalhe', ['id' => $id], Response::HTTP_SEE_OTHER);
        }

        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);
        $atual = $carrinho[$id] ?? 0;

        if ($atual + 1 > ($produto->getQuantidade() ?? 0)) {
            $this->addFlash('danger', 'Não há mais unidades disponíveis.');
        } else {
            $carrinho[$id] = $atual + 1;
            $session->set('carrinho', $carrinho);
            $this->addFlash('success', $produto->getNome().' adicionado ao carrinho.');
        }

        return $this->redirectToRoute('app_produto_detalhe', ['id' => $id], Response::HTTP_SEE_OTHER);
    }
}