<?php

namespace App\Tests\Controller;

use App\Entity\Categoria;
use App\Entity\Produto;
use App\Entity\Usuario;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProdutoLimitesTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $entityManager->createQuery('DELETE FROM App\Entity\Produto p')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Categoria c')->execute();
    }

    public function testFormularioLimitaOsCamposNoNavegador(): void
    {
        $this->autenticar();

        $crawler = $this->client->request('GET', '/app/produtos/cadastrar');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form[novalidate]');
        self::assertSelectorExists('input[name="produto[nome]"][maxlength="80"]');
        self::assertSelectorExists('input[name="produto[quantidade]"][max="10000"]');
        self::assertSelectorExists('textarea[name="produto[descricao]"][minlength="20"][maxlength="500"]');
        self::assertSelectorExists('input[name="produto[valor]"][maxlength="10"]');
        self::assertSelectorExists('input[name="produto[imagemUrl]"][maxlength="255"]');
        self::assertSelectorExists('input[name="produto[quantidade]"][data-controller="limite"]');
        self::assertSelectorExists('input[name="produto[valor]"][data-controller="limite"]');
    }

    public function testCadaCampoMostraARegraJuntoDoRotulo(): void
    {
        $this->autenticar();

        $this->client->request('GET', '/app/produtos/cadastrar');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', '3 a 80 caracteres.');
        self::assertSelectorTextContains('body', '0 a 10.000.');
        self::assertSelectorTextContains('body', '20 a 500 caracteres.');
        self::assertSelectorTextContains('body', 'Até R$ 1.000.000,00.');
        self::assertSelectorTextContains('body', 'Opcional.');
    }

    public function testCamposInvalidosFicamEmVermelhoComMensagem(): void
    {
        $this->autenticar();

        $crawler = $this->client->request('GET', '/app/produtos/cadastrar');
        $form = $crawler->selectButton('Cadastrar')->form([
            'produto[_token]' => $this->tokenCsrf(),
        ]);

        $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorCount(5, '.is-invalid');
        self::assertSelectorTextContains('body', 'Informe o nome do produto.');
        self::assertSelectorTextContains('body', 'Informe a quantidade.');
        self::assertSelectorTextContains('body', 'Informe a descrição.');
        self::assertSelectorTextContains('body', 'Informe o valor.');
        self::assertSelectorTextContains('body', 'Selecione a categoria.');
    }

    public function testQuantidadeAcimaDeDezMilMostraErroENaoSalva(): void
    {
        $this->autenticar();
        $categoria = $this->criarCategoria();

        $crawler = $this->client->request('GET', '/app/produtos/cadastrar');
        $form = $crawler->selectButton('Cadastrar')->form([
            'produto[nome]' => 'Fone Bluetooth',
            'produto[quantidade]' => '10001',
            'produto[_token]' => $this->tokenCsrf(),
            'produto[descricao]' => 'Fone de ouvido sem fio com estojo',
            'produto[valor]' => '199.90',
            'produto[categoria]' => (string) $categoria->getId(),
        ]);

        $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'Informe uma quantidade entre 0 e 10.000.');

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        self::assertSame(0, $entityManager->getRepository(Produto::class)->count([]));
    }

    public function testValorAcimaDeUmMilhaoMostraErroENaoSalva(): void
    {
        $this->autenticar();
        $categoria = $this->criarCategoria();

        $crawler = $this->client->request('GET', '/app/produtos/cadastrar');
        $form = $crawler->selectButton('Cadastrar')->form([
            'produto[nome]' => 'Fone Bluetooth',
            'produto[quantidade]' => '10',
            'produto[_token]' => $this->tokenCsrf(),
            'produto[descricao]' => 'Fone de ouvido sem fio com estojo',
            'produto[valor]' => '1000000.01',
            'produto[categoria]' => (string) $categoria->getId(),
        ]);

        $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'O valor máximo é R$ 1.000.000,00.');

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        self::assertSame(0, $entityManager->getRepository(Produto::class)->count([]));
    }

    private function tokenCsrf(): string
    {
        $token = str_repeat('a', 32);
        $this->client->getCookieJar()->set(new Cookie('csrf-token', $token));

        return $token;
    }

    private function criarCategoria(): Categoria
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $categoria = (new Categoria())->setNome('Eletrônicos');
        $entityManager->persist($categoria);
        $entityManager->flush();

        return $categoria;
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
}
