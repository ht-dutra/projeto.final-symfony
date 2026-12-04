<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261126223447 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Esta migração foi gerada antes de a coluna imagem_url existir.
        // Em bancos novos ela é pulada; em bancos antigos continua funcionando.
        if (!$schema->getTable('produto')->hasColumn('imagem_url')) {
            return;
        }

        $this->addSql('ALTER TABLE produto CHANGE imagem_url imagem_url LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        if (!$schema->getTable('produto')->hasColumn('imagem_url')) {
            return;
        }

        $this->addSql('ALTER TABLE produto CHANGE imagem_url imagem_url TINYTEXT DEFAULT NULL');
    }
}
