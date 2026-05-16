<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220713220218 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `order` ADD coupon_id INT DEFAULT NULL COMMENT \'ID купона\', ADD discount_type INT NOT NULL COMMENT \'Тип скидки\', ADD discount_amount INT NOT NULL COMMENT \'Размер скидки\'');
        $this->addSql('ALTER TABLE `order` ADD CONSTRAINT FK_F529939866C5951B FOREIGN KEY (coupon_id) REFERENCES coupon (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F529939866C5951B ON `order` (coupon_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `order` DROP FOREIGN KEY FK_F529939866C5951B');
        $this->addSql('DROP INDEX UNIQ_F529939866C5951B ON `order`');
        $this->addSql('ALTER TABLE `order` DROP coupon_id, DROP discount_type, DROP discount_amount');
    }
}
