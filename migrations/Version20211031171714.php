<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211031171714 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE brand ADD meta_title VARCHAR(255) DEFAULT NULL COMMENT \'Meta-title страницы\', ADD meta_description LONGTEXT DEFAULT NULL COMMENT \'Meta-description страницы\', CHANGE id id INT AUTO_INCREMENT NOT NULL COMMENT \'id бренда\', CHANGE name name VARCHAR(255) NOT NULL COMMENT \'Состояние страницы\', CHANGE alias alias VARCHAR(255) NOT NULL COMMENT \'Адрес бренда (алиас)\', CHANGE logo logo VARCHAR(255) DEFAULT NULL COMMENT \'Логотип бренда\', CHANGE description description VARCHAR(1500) DEFAULT NULL COMMENT \'Описание бренда\', CHANGE is_published is_published TINYINT(1) NOT NULL COMMENT \'Состояние бренда\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE brand DROP meta_title, DROP meta_description, CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE name name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, CHANGE alias alias VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, CHANGE logo logo VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, CHANGE description description VARCHAR(1500) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, CHANGE is_published is_published TINYINT(1) NOT NULL');
    }
}
