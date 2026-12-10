<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210024630 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE item_pedido (id INT AUTO_INCREMENT NOT NULL, quantidade INT NOT NULL, valor_unitario INT NOT NULL, pedido_id INT NOT NULL, produto_id INT NOT NULL, INDEX IDX_421563014854653A (pedido_id), INDEX IDX_42156301105CFD56 (produto_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pedido (id INT AUTO_INCREMENT NOT NULL, forma_pagamento VARCHAR(20) NOT NULL, valor_total INT NOT NULL, criado_em DATETIME NOT NULL, cliente_id INT NOT NULL, endereco_id INT NOT NULL, INDEX IDX_C4EC16CEDE734E51 (cliente_id), INDEX IDX_C4EC16CE1BB76823 (endereco_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE item_pedido ADD CONSTRAINT FK_421563014854653A FOREIGN KEY (pedido_id) REFERENCES pedido (id)');
        $this->addSql('ALTER TABLE item_pedido ADD CONSTRAINT FK_42156301105CFD56 FOREIGN KEY (produto_id) REFERENCES produto (id)');
        $this->addSql('ALTER TABLE pedido ADD CONSTRAINT FK_C4EC16CEDE734E51 FOREIGN KEY (cliente_id) REFERENCES cliente (id)');
        $this->addSql('ALTER TABLE pedido ADD CONSTRAINT FK_C4EC16CE1BB76823 FOREIGN KEY (endereco_id) REFERENCES endereco (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE item_pedido DROP FOREIGN KEY FK_421563014854653A');
        $this->addSql('ALTER TABLE item_pedido DROP FOREIGN KEY FK_42156301105CFD56');
        $this->addSql('ALTER TABLE pedido DROP FOREIGN KEY FK_C4EC16CEDE734E51');
        $this->addSql('ALTER TABLE pedido DROP FOREIGN KEY FK_C4EC16CE1BB76823');
        $this->addSql('DROP TABLE item_pedido');
        $this->addSql('DROP TABLE pedido');
    }
}
