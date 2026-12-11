<?php

namespace App\Entity;

use App\Repository\ClienteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClienteRepository::class)]

class Cliente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Informe o nome.')]
    #[Assert\Length(max: 100)]
    private ?string $nome = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Informe o e-mail.')]
    #[Assert\Email(message: 'O e-mail informado não é válido.')]
    private ?string $email = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Informe o telefone.')]
    #[Assert\Length(max: 20)]
    private ?string $telefone = null;

    #[ORM\Column(length: 14)]
    #[Assert\NotBlank(message: 'Informe o CPF.')]
    #[Assert\Regex(
        pattern: '/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/',
        message: 'CPF inválido. Use 000.000.000-00.',
    )]
    private ?string $cpf = null;
    
    #[ORM\Column]
    private ?\DateTimeImmutable $criadoEm = null;

    public function __construct()
    {
        $this->criadoEm = new \DateTimeImmutable();
    }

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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getTelefone(): ?string
    {
        return $this->telefone;
    }

    public function setTelefone(string $telefone): static
    {
        $this->telefone = $telefone;

        return $this;
    }

    public function getCpf(): ?string
    {
        return $this->cpf;
    }

    public function setCpf(string $cpf): static
    {
        $this->cpf = $cpf;

        return $this;
    }

    public function getCriadoEm(): ?\DateTimeImmutable
    {
        return $this->criadoEm;
    }

    public function setCriadoEm(\DateTimeImmutable $criadoEm): static
    {
        $this->criadoEm = $criadoEm;

        return $this;
    }
}
