<?php

namespace App\Entity;

use App\Enum\FormaPagamento;
use App\Repository\PedidoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PedidoRepository::class)]
class Pedido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Endereco $endereco = null;

    #[ORM\Column(type: Types::STRING, length: 20, enumType: FormaPagamento::class)]
    private ?FormaPagamento $formaPagamento = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $total = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $criadoEm = null;

    /** @var Collection<int, PedidoItem> */
    #[ORM\OneToMany(
        targetEntity: PedidoItem::class,
        mappedBy: 'pedido',
        cascade: ['persist'],
        orphanRemoval: true,
    )]
    private Collection $itens;

    public function __construct()
    {
        $this->criadoEm = new \DateTimeImmutable();
        $this->itens = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getCliente(): ?Cliente { return $this->cliente; }
    public function setCliente(?Cliente $cliente): static { $this->cliente = $cliente; return $this; }

    public function getEndereco(): ?Endereco { return $this->endereco; }
    public function setEndereco(?Endereco $endereco): static { $this->endereco = $endereco; return $this; }

    public function getFormaPagamento(): ?FormaPagamento { return $this->formaPagamento; }
    public function setFormaPagamento(FormaPagamento $formaPagamento): static { $this->formaPagamento = $formaPagamento; return $this; }

    public function getTotal(): ?string { return $this->total; }
    public function setTotal(string $total): static { $this->total = $total; return $this; }

    public function getCriadoEm(): ?\DateTimeImmutable { return $this->criadoEm; }
    public function setCriadoEm(\DateTimeImmutable $criadoEm): static { $this->criadoEm = $criadoEm; return $this; }

    /** @return Collection<int, PedidoItem> */
    public function getItens(): Collection { return $this->itens; }

    public function addItem(PedidoItem $item): static
    {
        if (!$this->itens->contains($item)) {
            $this->itens->add($item);
            $item->setPedido($this);
        }

        return $this;
    }

    public function removeItem(PedidoItem $item): static
    {
        if ($this->itens->removeElement($item) && $item->getPedido() === $this) {
            $item->setPedido(null);
        }

        return $this;
    }
}