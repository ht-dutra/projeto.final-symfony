<?php

namespace App\Tests\Controller;

use App\Entity\Cliente;
use App\Entity\Endereco;
use App\Entity\Pedido;
use App\Entity\Usuario;
use App\Enum\FormaPagamento;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PedidoListagemTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $entityManager->createQuery('DELETE FROM App\Entity\PedidoItem i')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Pedido p')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Endereco e')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Cliente c')->execute();
    }

    public function testRedirecionaParaLoginSemAutenticacao(): void
    {
        $this->client->request('GET', '/app/pedidos');

        self::assertResponseRedirects('/login');
    }

    public function testListaPedidosComNumeroDataClienteETotal(): void
    {
        $this->autenticar();
        $this->criarPedido('Maria Silva', '149.90');

        $this->client->request('GET', '/app/pedidos');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('table', 'Número');
        self::assertSelectorTextContains('table', 'Data');
        self::assertSelectorTextContains('table', 'Cliente');
        self::assertSelectorTextContains('table', 'Total');
        self::assertSelectorTextContains('tbody', 'Maria Silva');
        self::assertSelectorTextContains('tbody', 'R$ 149,90');
    }

    public function testMostraEstadoVazioQuandoNaoHaPedidos(): void
    {
        $this->autenticar();

        $this->client->request('GET', '/app/pedidos');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.nd-empty', 'Nenhum pedido registrado');
    }

    public function testLinkPedidosApareceNoMenuDoPainel(): void
    {
        $this->autenticar();

        $this->client->request('GET', '/app/produtos');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('.nd-nav__links a[href="/app/pedidos"]');
    }

    private function autenticar(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $usuario = $entityManager->getRepository(Usuario::class)
            ->findOneBy(['email' => 'admin@nerddev.test']);

        if (null === $usuario) {
            $usuario = (new Usuario())->setEmail('admin@nerddev.test');
            $entityManager->persist($usuario);
        }

        $usuario->setPassword(password_hash('senha-teste', PASSWORD_BCRYPT));
        $entityManager->flush();

        $this->client->loginUser($usuario);
    }

    private function criarPedido(string $nomeCliente, string $total): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $cliente = (new Cliente())
            ->setNome($nomeCliente)
            ->setEmail('cliente@nerddev.test')
            ->setTelefone('11999999999')
            ->setCpf('12345678909');

        $entityManager->persist($cliente);

        $endereco = (new Endereco())
            ->setCep('01001-000')
            ->setLogradouro('Praça da Sé')
            ->setNumero('1')
            ->setBairro('Sé')
            ->setCidade('São Paulo')
            ->setUf('SP')
            ->setCliente($cliente);

        $entityManager->persist($endereco);

        $pedido = (new Pedido())
            ->setCliente($cliente)
            ->setEndereco($endereco)
            ->setFormaPagamento(FormaPagamento::PIX)
            ->setTotal($total);

        $entityManager->persist($pedido);
        $entityManager->flush();
    }
}
