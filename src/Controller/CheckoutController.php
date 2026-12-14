<?php

namespace App\Controller;

use App\Dto\Checkout;
use App\Entity\Pedido;
use App\Entity\PedidoItem;
use App\Form\CheckoutType;
use App\Repository\PedidoRepository;
use App\Service\CarrinhoService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Routing\Attribute\Route;

final class CheckoutController extends AbstractController
{
    private const SESSAO_ULTIMO_PEDIDO = 'checkout_ultimo_pedido';

    #[Route('/checkout', name: 'app_checkout', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        CarrinhoService $carrinho,
        EntityManagerInterface $em,
        LockFactory $lockFactory,
    ): Response {
        $resumo = $carrinho->resumo();

        if ([] === $resumo['linhas']) {
            $this->addFlash('danger', 'Seu carrinho está vazio. Adicione produtos antes de finalizar.');

            return $this->redirectToRoute('app_carrinho_index', [], Response::HTTP_SEE_OTHER);
        }

        $checkout = new Checkout();
        $form = $this->createForm(CheckoutType::class, $checkout);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Uma finalização por vez: evita que duas abas vendam o mesmo estoque.
            $lock = $lockFactory->createLock('checkout');
            $lock->acquire(true);

            try {
                // Relê o estoque do banco depois de pegar a trava.
                $em->clear();
                $resumo = $carrinho->resumo();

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

                // O checkout é público: guardamos o pedido na sessão para que só
                // quem acabou de comprar consiga abrir a tela de confirmação.
                $request->getSession()->set(self::SESSAO_ULTIMO_PEDIDO, $pedido->getId());

                return $this->redirectToRoute('app_checkout_confirmacao', ['id' => $pedido->getId()], Response::HTTP_SEE_OTHER);
            } finally {
                $lock->release();
            }
        }

        return $this->render('checkout/index.html.twig', [
            'form' => $form,
            'linhas' => $resumo['linhas'],
            'total' => $resumo['total'],
        ]);
    }

    #[Route('/checkout/confirmacao/{id}', name: 'app_checkout_confirmacao', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function confirmacao(int $id, Request $request, PedidoRepository $pedidos): Response
    {
        if ($request->getSession()->get(self::SESSAO_ULTIMO_PEDIDO) !== $id) {
            return $this->redirectToRoute('app_app');
        }

        $pedido = $pedidos->find($id);

        if (null === $pedido) {
            return $this->redirectToRoute('app_app');
        }

        return $this->render('checkout/confirmacao.html.twig', [
            'pedido' => $pedido,
        ]);
    }
}