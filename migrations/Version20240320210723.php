<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240320210723 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE price_history (id INT AUTO_INCREMENT NOT NULL, price DOUBLE PRECISION NOT NULL, updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available TINYINT(1) NOT NULL, currency VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE price_history_product (price_history_id INT NOT NULL, product_id INT NOT NULL, INDEX IDX_3541BF55AA8D8B56 (price_history_id), INDEX IDX_3541BF554584665A (product_id), PRIMARY KEY(price_history_id, product_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE price_history_product ADD CONSTRAINT FK_3541BF55AA8D8B56 FOREIGN KEY (price_history_id) REFERENCES price_history (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE price_history_product ADD CONSTRAINT FK_3541BF554584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE price ADD quantity INT DEFAULT NULL, DROP previous_price');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE price_history_product DROP FOREIGN KEY FK_3541BF55AA8D8B56');
        $this->addSql('ALTER TABLE price_history_product DROP FOREIGN KEY FK_3541BF554584665A');
        $this->addSql('DROP TABLE price_history');
        $this->addSql('DROP TABLE price_history_product');
        $this->addSql('ALTER TABLE price ADD previous_price DOUBLE PRECISION DEFAULT NULL, DROP quantity');
    }
}
