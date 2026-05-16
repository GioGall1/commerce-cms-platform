<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211128233755 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE post (id INT AUTO_INCREMENT NOT NULL COMMENT \'ID записи\', is_active TINYINT(1) NOT NULL COMMENT \'Флаг публикации\', alias VARCHAR(255) NOT NULL COMMENT \'Адрес сраницы\', title VARCHAR(255) NOT NULL COMMENT \'Загловок записи\', body LONGTEXT DEFAULT NULL COMMENT \'Контент (тело записи)\', meta_title VARCHAR(255) DEFAULT NULL COMMENT \'Meta-title записи\', meta_description LONGTEXT DEFAULT NULL COMMENT \'Meta-description записи\', created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата создания(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата обновления(DC2Type:datetime_immutable)\', deleted_at DATETIME DEFAULT NULL COMMENT \'Дата удаления(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_5A8A6C8DE16C6B94 (alias), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE post');
    }
}
