<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210192132 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE pedido_item (id INT AUTO_INCREMENT NOT NULL, quantidade INT NOT NULL, preco_unitario NUMERIC(10, 2) NOT NULL, subtotal NUMERIC(10, 2) NOT NULL, pedido_id INT NOT NULL, produto_id INT NOT NULL, INDEX IDX_6E0730724854653A (pedido_id), INDEX IDX_6E073072105CFD56 (produto_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE pedido_item ADD CONSTRAINT FK_6E0730724854653A FOREIGN KEY (pedido_id) REFERENCES pedido (id)');
        $this->addSql('ALTER TABLE pedido_item ADD CONSTRAINT FK_6E073072105CFD56 FOREIGN KEY (produto_id) REFERENCES produto (id)');
        $this->addSql('ALTER TABLE item_pedido DROP FOREIGN KEY `FK_42156301105CFD56`');
        $this->addSql('ALTER TABLE item_pedido DROP FOREIGN KEY `FK_421563014854653A`');
        $this->addSql('DROP TABLE item_pedido');
        $this->addSql('ALTER TABLE pedido ADD total NUMERIC(10, 2) NOT NULL, DROP valor_total');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE item_pedido (id INT AUTO_INCREMENT NOT NULL, quantidade INT NOT NULL, valor_unitario INT NOT NULL, pedido_id INT NOT NULL, produto_id INT NOT NULL, INDEX IDX_42156301105CFD56 (produto_id), INDEX IDX_421563014854653A (pedido_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE item_pedido ADD CONSTRAINT `FK_42156301105CFD56` FOREIGN KEY (produto_id) REFERENCES produto (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE item_pedido ADD CONSTRAINT `FK_421563014854653A` FOREIGN KEY (pedido_id) REFERENCES pedido (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE pedido_item DROP FOREIGN KEY FK_6E0730724854653A');
        $this->addSql('ALTER TABLE pedido_item DROP FOREIGN KEY FK_6E073072105CFD56');
        $this->addSql('DROP TABLE pedido_item');
        $this->addSql('ALTER TABLE pedido ADD valor_total INT NOT NULL, DROP total');
    }
}
