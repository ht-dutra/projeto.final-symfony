<?php

namespace App\Controller;

use App\Dto\Checkout;
use App\Entity\Pedido;
use App\Entity\PedidoItem;
use App\Form\CheckoutType;
use App\Service\CarrinhoService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CheckoutController extends AbstractController
{
    #[Route('/checkout', name: 'app_checkout', methods: ['GET', 'POST'])]
    public function index(Request $request, CarrinhoService $carrinho, EntityManagerInterface $em): Response
    {
        $resumo = $carrinho->resumo();

        if ([] === $resumo['linhas']) {
            return $this->redirectToRoute('app_carrinho_index');
        }

        $checkout = new Checkout();
        $form = $this->createForm(CheckoutType::class, $checkout);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($resumo['linhas'] as $linha) {
                if ($linha['quantidade'] > ($linha['produto']->getQuantidade() ?? 0)) {
                    $this->addFlash('danger', 'Estoque insuficiente para '.$linha['produto']->getNome().'.');

                    return $this->redirectToRoute('app_carrinho_index', [], Response::HTTP_SEE_OTHER);
                }
            }

            $cliente = $checkout->getCliente();
            $endereco = $checkout->getEndereco();
            $endereco->setCliente($cliente);

            $pedido = (new Pedido())
                ->setCliente($cliente)
                ->setEndereco($endereco)
                ->setFormaPagamento($checkout->getFormaPagamento())
                ->setTotal(number_format($resumo['total'], 2, '.', ''));

            foreach ($resumo['linhas'] as $linha) {
                $pedido->addItem((new PedidoItem())
                    ->setProduto($linha['produto'])
                    ->setQuantidade($linha['quantidade'])
                    ->setPrecoUnitario($linha['produto']->getValor())
                    ->setSubtotal(number_format($linha['subtotal'], 2, '.', '')));
            }

            $em->wrapInTransaction(function () use ($em, $cliente, $endereco, $pedido, $resumo): void {
                foreach ($resumo['linhas'] as $linha) {
                    $produto = $linha['produto'];
                    $produto->setQuantidade(($produto->getQuantidade() ?? 0) - $linha['quantidade']);
                }

                $em->persist($cliente);
                $em->persist($endereco);
                $em->persist($pedido);
            });

            $carrinho->limpar();

            return $this->redirectToRoute('app_app', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('checkout/index.html.twig', [
            'form' => $form,
            'linhas' => $resumo['linhas'],
            'total' => $resumo['total'],
        ]);
    }
}
