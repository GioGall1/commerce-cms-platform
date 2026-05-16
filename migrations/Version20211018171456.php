<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211018171456 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE page (id INT AUTO_INCREMENT NOT NULL COMMENT \'id Сущности Page\', is_active TINYINT(1) NOT NULL COMMENT \'Состояние страницы\', created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата создания(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата обновления(DC2Type:datetime_immutable)\', deleted_at DATETIME DEFAULT NULL COMMENT \'Дата удаления(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE page_extra (id INT AUTO_INCREMENT NOT NULL COMMENT \'id Сущности PageExtra\', page_id INT NOT NULL COMMENT \'id Сущности Page\', alias VARCHAR(255) NOT NULL COMMENT \'Адрес сраницы\', title VARCHAR(255) NOT NULL COMMENT \'Загловок страницы\', body LONGTEXT DEFAULT NULL COMMENT \'Контент страницы\', meta_title VARCHAR(255) DEFAULT NULL COMMENT \'Meta-title страницы\', meta_description LONGTEXT DEFAULT NULL COMMENT \'Meta-description страницы\', created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата создания(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата обновления(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_2BBEF2B3E16C6B94 (alias), UNIQUE INDEX UNIQ_2BBEF2B3C4663E4 (page_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE page_extra ADD CONSTRAINT FK_2BBEF2B3C4663E4 FOREIGN KEY (page_id) REFERENCES page (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE page_extra DROP FOREIGN KEY FK_2BBEF2B3C4663E4');
        $this->addSql('DROP TABLE page');
        $this->addSql('DROP TABLE page_extra');
    }
}
