<?php

namespace App\Tests\Controller;

use App\Entity\Categoria;
use App\Entity\Produto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class VitrineFiltroTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $entityManager->createQuery('DELETE FROM App\Entity\Produto p')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Categoria c')->execute();
    }

    public function testMostraTodosOsProdutosSemFiltro(): void
    {
        $this->criarProdutos();

        $this->client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main', 'Fone Bluetooth');
        self::assertSelectorTextContains('main', 'Romance');
    }

    public function testFiltraProdutosPelaCategoriaSelecionada(): void
    {
        [$eletronicos] = $this->criarProdutos();

        $this->client->request('GET', '/?categoria='.$eletronicos->getId());

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main', 'Fone Bluetooth');
        self::assertSelectorTextNotContains('main', 'Romance');
        self::assertSelectorTextContains('main', 'produto em');
    }

    public function testCategoriaInexistenteRetorna404(): void
    {
        $this->client->request('GET', '/?categoria=999999');

        self::assertResponseStatusCodeSame(404);
    }

    public function testCategoriaComValorInvalidoRetorna404(): void
    {
        $this->client->request('GET', '/?categoria=abc');

        self::assertResponseStatusCodeSame(404);
    }

    /**
     * @return array{0: Categoria, 1: Categoria}
     */
    private function criarProdutos(): array
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $eletronicos = (new Categoria())->setNome('Eletrônicos');
        $livros = (new Categoria())->setNome('Livros');
        $entityManager->persist($eletronicos);
        $entityManager->persist($livros);

        $entityManager->persist(
            (new Produto())
                ->setNome('Fone Bluetooth')
                ->setDescricao('Fone sem fio')
                ->setQuantidade(3)
                ->setValor('199.90')
                ->setCategoria($eletronicos)
        );

        $entityManager->persist(
            (new Produto())
                ->setNome('Romance')
                ->setDescricao('Livro de ficção')
                ->setQuantidade(1)
                ->setValor('49.90')
                ->setCategoria($livros)
        );

        $entityManager->flush();

        return [$eletronicos, $livros];
    }
}
