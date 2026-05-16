<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220325150943 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE coupon (id INT AUTO_INCREMENT NOT NULL COMMENT \'ID купона\', code VARCHAR(255) NOT NULL COMMENT \'Код\', discount_amount INT NOT NULL COMMENT \'Размер скидки\', discount_type INT NOT NULL COMMENT \'Тип скидки\', start_datetime DATETIME DEFAULT NULL COMMENT \'Срок действия купона(DC2Type:datetime_immutable)\', end_datetime DATETIME DEFAULT NULL COMMENT \'Срок действия купона(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата создания(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата обновления(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE ticker CHANGE start_datetime start_datetime DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT \'Дата создания(DC2Type:datetime_immutable)\', CHANGE end_datetime end_datetime DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT \'Дата обновления(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE coupon');
        $this->addSql('ALTER TABLE ticker CHANGE start_datetime start_datetime DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE end_datetime end_datetime DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }
}
