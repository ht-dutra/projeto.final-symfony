<?php

namespace App\Entity;

use App\Repository\PedidoItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PedidoItemRepository::class)]
class PedidoItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'itens')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pedido $pedido = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produto $produto = null;

    #[ORM\Column]
    private ?int $quantidade = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $precoUnitario = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $subtotal = null;

    public function getId(): ?int { return $this->id; }

    public function getPedido(): ?Pedido { return $this->pedido; }
    public function setPedido(?Pedido $pedido): static { $this->pedido = $pedido; return $this; }

    public function getProduto(): ?Produto { return $this->produto; }
    public function setProduto(?Produto $produto): static { $this->produto = $produto; return $this; }

    public function getQuantidade(): ?int { return $this->quantidade; }
    public function setQuantidade(int $quantidade): static { $this->quantidade = $quantidade; return $this; }

    public function getPrecoUnitario(): ?string { return $this->precoUnitario; }
    public function setPrecoUnitario(string $precoUnitario): static { $this->precoUnitario = $precoUnitario; return $this; }

    public function getSubtotal(): ?string { return $this->subtotal; }
    public function setSubtotal(string $subtotal): static { $this->subtotal = $subtotal; return $this; }
}