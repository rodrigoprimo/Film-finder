<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240528200551 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE raw_product ADD seller_id INT NOT NULL, DROP seller');
        $this->addSql('ALTER TABLE raw_product ADD CONSTRAINT FK_A50EA1358DE820D9 FOREIGN KEY (seller_id) REFERENCES seller (id)');
        $this->addSql('CREATE INDEX IDX_A50EA1358DE820D9 ON raw_product (seller_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE raw_product DROP FOREIGN KEY FK_A50EA1358DE820D9');
        $this->addSql('DROP INDEX IDX_A50EA1358DE820D9 ON raw_product');
        $this->addSql('ALTER TABLE raw_product ADD seller VARCHAR(255) NOT NULL, DROP seller_id');
    }
}
