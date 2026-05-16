<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220703200820 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE gift_in_order (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, is_active TINYINT(1) NOT NULL, order_amount_to INT NOT NULL, order_amount_from INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE gift_in_order_product (gift_in_order_id INT NOT NULL, product_id INT NOT NULL COMMENT \'id товара\', INDEX IDX_34DB61EEFD13DB53 (gift_in_order_id), INDEX IDX_34DB61EE4584665A (product_id), PRIMARY KEY(gift_in_order_id, product_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE gift_in_order_product ADD CONSTRAINT FK_34DB61EEFD13DB53 FOREIGN KEY (gift_in_order_id) REFERENCES gift_in_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE gift_in_order_product ADD CONSTRAINT FK_34DB61EE4584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE gift_in_order_product DROP FOREIGN KEY FK_34DB61EEFD13DB53');
        $this->addSql('DROP TABLE gift_in_order');
        $this->addSql('DROP TABLE gift_in_order_product');
    }
}
