<?php

namespace App\Entity;

use App\Repository\EnderecoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EnderecoRepository::class)]
class Endereco
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 9)]
    #[Assert\NotBlank(message: 'Informe o CEP.')]
    #[Assert\Regex(pattern: '/^\d{5}-?\d{3}$/', message: 'CEP inválido. Use 00000-000.')]
    private ?string $cep = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Informe o logradouro.')]
    #[Assert\Length(max: 150)]
    private ?string $logradouro = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Informe o número.')]
    #[Assert\Length(max: 20)]
    private ?string $numero = null;
    
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $complemento = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Informe o bairro.')]
    #[Assert\Length(max: 100)]
    private ?string $bairro = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Informe a cidade.')]
    #[Assert\Length(max: 100)]
    private ?string $cidade = null;

    #[ORM\Column(length: 2)]
    #[Assert\NotBlank(message: 'Informe a UF.')]
    #[Assert\Length(min: 2, max: 2, exactMessage: 'Use a sigla com 2 letras.')]
    private ?string $uf = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCep(): ?string
    {
        return $this->cep;
    }

    public function setCep(string $cep): static
    {
        $this->cep = $cep;

        return $this;
    }

    public function getLogradouro(): ?string
    {
        return $this->logradouro;
    }

    public function setLogradouro(string $logradouro): static
    {
        $this->logradouro = $logradouro;

        return $this;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getComplemento(): ?string
    {
        return $this->complemento;
    }

    public function setComplemento(?string $complemento): static
    {
        $this->complemento = $complemento;

        return $this;
    }

    public function getBairro(): ?string
    {
        return $this->bairro;
    }

    public function setBairro(string $bairro): static
    {
        $this->bairro = $bairro;

        return $this;
    }

    public function getCidade(): ?string
    {
        return $this->cidade;
    }

    public function setCidade(string $cidade): static
    {
        $this->cidade = $cidade;

        return $this;
    }

    public function getUf(): ?string
    {
        return $this->uf;
    }

    public function setUf(string $uf): static
    {
        $this->uf = $uf;

        return $this;
    }

    public function getCliente(): ?Cliente
    {
        return $this->cliente;
    }

    public function setCliente(?Cliente $cliente): static
    {
        $this->cliente = $cliente;

        return $this;
    }
}
