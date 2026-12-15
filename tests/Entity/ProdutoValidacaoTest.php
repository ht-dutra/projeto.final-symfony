<?php

namespace App\Tests\Entity;

use App\Entity\Categoria;
use App\Entity\Produto;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ProdutoValidacaoTest extends KernelTestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->validator = static::getContainer()->get(ValidatorInterface::class);
    }

    public function testProdutoValidoPassa(): void
    {
        $produto = $this->criarProduto();

        self::assertCount(0, $this->validator->validate($produto));
    }

    public function testQuantidadeAcimaDoLimiteERejeitada(): void
    {
        $produto = $this->criarProduto()->setQuantidade(10001);

        self::assertSame(
            'Informe uma quantidade entre 0 e 10.000.',
            $this->mensagemDoCampo($produto, 'quantidade')
        );
    }

    public function testQuantidadeNegativaERejeitada(): void
    {
        $produto = $this->criarProduto()->setQuantidade(-1);

        self::assertSame(
            'Informe uma quantidade entre 0 e 10.000.',
            $this->mensagemDoCampo($produto, 'quantidade')
        );
    }

    public function testNomeComMaisDe80CaracteresERejeitado(): void
    {
        $produto = $this->criarProduto()->setNome(str_repeat('a', 81));

        self::assertSame(
            'O nome pode ter no máximo 80 caracteres.',
            $this->mensagemDoCampo($produto, 'nome')
        );
    }

    public function testNomeComMenosDe3CaracteresERejeitado(): void
    {
        $produto = $this->criarProduto()->setNome('ab');

        self::assertSame(
            'O nome precisa ter pelo menos 3 caracteres.',
            $this->mensagemDoCampo($produto, 'nome')
        );
    }

    public function testDescricaoComMaisDe500CaracteresERejeitada(): void
    {
        $produto = $this->criarProduto()->setDescricao(str_repeat('a', 501));

        self::assertSame(
            'A descrição pode ter no máximo 500 caracteres.',
            $this->mensagemDoCampo($produto, 'descricao')
        );
    }

    public function testDescricaoComMenosDe20CaracteresERejeitada(): void
    {
        $produto = $this->criarProduto()->setDescricao(str_repeat('a', 19));

        self::assertSame(
            'A descrição precisa ter pelo menos 20 caracteres.',
            $this->mensagemDoCampo($produto, 'descricao')
        );
    }

    public function testValorAcimaDeUmMilhaoERejeitado(): void
    {
        $produto = $this->criarProduto()->setValor('1000000.01');

        self::assertSame(
            'O valor máximo é R$ 1.000.000,00.',
            $this->mensagemDoCampo($produto, 'valor')
        );
    }

    public function testValorZeroERejeitado(): void
    {
        $produto = $this->criarProduto()->setValor('0');

        self::assertSame(
            'O valor deve ser maior que zero.',
            $this->mensagemDoCampo($produto, 'valor')
        );
    }

    public function testValorNaoNumericoERejeitado(): void
    {
        $produto = $this->criarProduto()->setValor('abc');

        self::assertSame(
            'Informe o valor em reais, como 199.90.',
            $this->mensagemDoCampo($produto, 'valor')
        );
    }

    private function criarProduto(): Produto
    {
        return (new Produto())
            ->setNome('Fone Bluetooth')
            ->setDescricao('Fone de ouvido sem fio com estojo')
            ->setQuantidade(10)
            ->setValor('199.90')
            ->setCategoria((new Categoria())->setNome('Eletrônicos'));
    }

    private function mensagemDoCampo(Produto $produto, string $campo): ?string
    {
        foreach ($this->validator->validate($produto) as $erro) {
            if ($erro->getPropertyPath() === $campo) {
                return $erro->getMessage();
            }
        }

        return null;
    }
}
