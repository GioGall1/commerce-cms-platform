<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211218145020 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE product_property (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, is_active TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product_property_product (product_property_id INT NOT NULL, product_id INT NOT NULL COMMENT \'id товара\', INDEX IDX_40B2A29F8BD8DF3 (product_property_id), INDEX IDX_40B2A294584665A (product_id), PRIMARY KEY(product_property_id, product_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product_property_category (product_property_id INT NOT NULL, category_id INT NOT NULL, INDEX IDX_EC4E1FD6F8BD8DF3 (product_property_id), INDEX IDX_EC4E1FD612469DE2 (category_id), PRIMARY KEY(product_property_id, category_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE product_property_product ADD CONSTRAINT FK_40B2A29F8BD8DF3 FOREIGN KEY (product_property_id) REFERENCES product_property (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE product_property_product ADD CONSTRAINT FK_40B2A294584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE product_property_category ADD CONSTRAINT FK_EC4E1FD6F8BD8DF3 FOREIGN KEY (product_property_id) REFERENCES product_property (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE product_property_category ADD CONSTRAINT FK_EC4E1FD612469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product_property_product DROP FOREIGN KEY FK_40B2A29F8BD8DF3');
        $this->addSql('ALTER TABLE product_property_category DROP FOREIGN KEY FK_EC4E1FD6F8BD8DF3');
        $this->addSql('DROP TABLE product_property');
        $this->addSql('DROP TABLE product_property_product');
        $this->addSql('DROP TABLE product_property_category');
    }
}
