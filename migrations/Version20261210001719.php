<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210001719 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE cliente (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, telefone VARCHAR(20) NOT NULL, cpf VARCHAR(14) NOT NULL, criado_em DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE endereco (id INT AUTO_INCREMENT NOT NULL, cep VARCHAR(9) NOT NULL, logradouro VARCHAR(150) NOT NULL, numero VARCHAR(20) NOT NULL, complemento VARCHAR(100) DEFAULT NULL, bairro VARCHAR(100) NOT NULL, cidade VARCHAR(100) NOT NULL, uf VARCHAR(2) NOT NULL, cliente_id INT NOT NULL, INDEX IDX_F8E0D60EDE734E51 (cliente_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE endereco ADD CONSTRAINT FK_F8E0D60EDE734E51 FOREIGN KEY (cliente_id) REFERENCES cliente (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE endereco DROP FOREIGN KEY FK_F8E0D60EDE734E51');
        $this->addSql('DROP TABLE cliente');
        $this->addSql('DROP TABLE endereco');
    }
}
