<?php

namespace App\Dto;

use App\Entity\Cliente;
use App\Entity\Endereco;
use App\Enum\FormaPagamento;
use Symfony\Component\Validator\Constraints as Assert;

final class Checkout
{
    #[Assert\Valid]
    private Cliente $cliente;

    #[Assert\Valid]
    private Endereco $endereco;

    #[Assert\NotNull(message: 'Escolha uma forma de pagamento.')]
    private ?FormaPagamento $formaPagamento = null;

    public function __construct()
    {
        $this->cliente = new Cliente();
        $this->endereco = new Endereco();
    }

    public function getCliente(): Cliente
    {
        return $this->cliente;
    }

    public function setCliente(Cliente $cliente): static
    {
        $this->cliente = $cliente;

        return $this;
    }

    public function getEndereco(): Endereco
    {
        return $this->endereco;
    }

    public function setEndereco(Endereco $endereco): static
    {
        $this->endereco = $endereco;

        return $this;
    }

    public function getFormaPagamento(): ?FormaPagamento
    {
        return $this->formaPagamento;
    }

    public function setFormaPagamento(?FormaPagamento $formaPagamento): static
    {
        $this->formaPagamento = $formaPagamento;

        return $this;
    }
}
