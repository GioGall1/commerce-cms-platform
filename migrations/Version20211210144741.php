<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211210144741 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `order` ADD fio VARCHAR(255) NOT NULL COMMENT \'ФИО\', ADD comment VARCHAR(255) NOT NULL COMMENT \'Комментарий\', ADD adress VARCHAR(255) NOT NULL COMMENT \'Адрес доставки\', ADD email VARCHAR(255) NOT NULL COMMENT \'Email\', ADD phone VARCHAR(255) NOT NULL COMMENT \'Телефон\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `order` DROP fio, DROP comment, DROP adress, DROP email, DROP phone');
    }
}
