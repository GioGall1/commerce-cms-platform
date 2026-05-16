<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211025200014 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE product (id INT AUTO_INCREMENT NOT NULL COMMENT \'id товара\', alias VARCHAR(255) NOT NULL COMMENT \'Alias страницы\', name VARCHAR(255) NOT NULL COMMENT \'Наименование\', sku VARCHAR(255) NOT NULL, price INT NOT NULL COMMENT \'Цена\', old_price INT NOT NULL COMMENT \'Старая цена\', is_published TINYINT(1) NOT NULL COMMENT \'Опубликовано\', discount_percent INT NOT NULL COMMENT \'Скидка в %\', created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата создания(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата обновления(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_D34A04ADE16C6B94 (alias), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE product');
    }
}
