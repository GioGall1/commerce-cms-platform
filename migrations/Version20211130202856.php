<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211130202856 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product ADD composition LONGTEXT DEFAULT NULL COMMENT \'Состав\', ADD effect LONGTEXT DEFAULT NULL COMMENT \'Эффект\', ADD method_of_applying LONGTEXT DEFAULT NULL COMMENT \'Метод применения\', ADD result LONGTEXT DEFAULT NULL COMMENT \'Результат\', ADD texture LONGTEXT DEFAULT NULL COMMENT \'Текстура товара\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product DROP composition, DROP effect, DROP method_of_applying, DROP result, DROP texture');
    }
}
