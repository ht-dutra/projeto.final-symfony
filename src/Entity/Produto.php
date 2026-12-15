<?php

namespace App\Entity;

use App\Repository\ProdutoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProdutoRepository::class)]
class Produto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Informe o nome do produto.')]
    #[Assert\Length(
        min: 3,
        max: 80,
        minMessage: 'O nome precisa ter pelo menos 3 caracteres.',
        maxMessage: 'O nome pode ter no máximo 80 caracteres.',
    )]
    private ?string $nome = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Informe a quantidade.')]
    #[Assert\Range(
        min: 0,
        max: 10000,
        notInRangeMessage: 'Informe uma quantidade entre 0 e 10.000.',
    )]
    private ?int $quantidade = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Informe a descrição.')]
    #[Assert\Length(
        min: 20,
        max: 500,
        minMessage: 'A descrição precisa ter pelo menos 20 caracteres.',
        maxMessage: 'A descrição pode ter no máximo 500 caracteres.',
    )]
    private ?string $descricao = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Informe o valor.')]
    #[Assert\Type(type: 'numeric', message: 'Informe o valor em reais, como 199.90.')]
    #[Assert\Positive(message: 'O valor deve ser maior que zero.')]
    #[Assert\LessThanOrEqual(value: 1000000, message: 'O valor máximo é R$ 1.000.000,00.')]
    private ?string $valor = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Selecione a categoria.')]
    private ?Categoria $categoria = null;

    #[ORM\Column(type: "text", nullable: true)]
    #[Assert\Length(max: 255, maxMessage: 'O link da imagem pode ter no máximo 255 caracteres.')]
    private ?string $imagemUrl = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(string $nome): static
    {
        $this->nome = $nome;

        return $this;
    }

    public function getQuantidade(): ?int
    {
        return $this->quantidade;
    }

    public function setQuantidade(int $quantidade): static
    {
        $this->quantidade = $quantidade;

        return $this;
    }

    public function isEsgotado(): bool
    {
        return ($this->quantidade ?? 0) < 1;
    }

    public function isDisponivel(): bool
    {
        return !$this->isEsgotado();
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): static
    {
        $this->descricao = $descricao;

        return $this;
    }

    public function getValor(): ?string
    {
        return $this->valor;
    }

    public function setValor(string $valor): static
    {
        $this->valor = $valor;

        return $this;
    }

    public function getCategoria(): ?Categoria
    {
        return $this->categoria;
    }

    public function setCategoria(?Categoria $categoria): static
    {
        $this->categoria = $categoria;

        return $this;
    }

    public function getImagemUrl(): ?string
    {
        return $this->imagemUrl;
    }

    public function setImagemUrl(?string $imagemUrl): static
    {
        $this->imagemUrl = $imagemUrl;

        return $this;
    }
}
