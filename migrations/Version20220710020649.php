<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220710020649 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cart_item CHANGE is_gift is_gift TINYINT(1) DEFAULT false NOT NULL COMMENT \'Флаг: Это подарок\'');
        $this->addSql('ALTER TABLE `order` CHANGE payment_type payment_type VARCHAR(255) NOT NULL COMMENT \'Способ оплаты\', CHANGE chosen_post chosen_post VARCHAR(255) DEFAULT NULL COMMENT \'Код пункта самовывоза\', CHANGE delivety_type delivery_type VARCHAR(255) NOT NULL COMMENT \'Доставка\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cart_item CHANGE is_gift is_gift TINYINT(1) DEFAULT 0 NOT NULL COMMENT \'Флаг: Это подарок\'');
        $this->addSql('ALTER TABLE `order` CHANGE payment_type payment_type VARCHAR(255) NOT NULL COMMENT \'Оплата\', CHANGE chosen_post chosen_post VARCHAR(255) DEFAULT NULL COMMENT \'Оплата\', CHANGE delivery_type delivety_type VARCHAR(255) NOT NULL COMMENT \'Доставка\'');
    }
}
