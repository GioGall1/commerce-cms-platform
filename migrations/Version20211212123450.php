<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211212123450 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
   #     $this->addSql('CREATE TABLE order_item (id INT AUTO_INCREMENT NOT NULL, product_id INT NOT NULL COMMENT \'id товара\', customer_order_id INT NOT NULL, name VARCHAR(255) NOT NULL, price INT NOT NULL, old_price INT DEFAULT NULL, quantity INT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата создания(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'Дата обновления(DC2Type:datetime_immutable)\', INDEX IDX_52EA1F094584665A (product_id), INDEX IDX_52EA1F09A15A2E17 (customer_order_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
   #     $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F094584665A FOREIGN KEY (product_id) REFERENCES product (id)');
    #    $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F09A15A2E17 FOREIGN KEY (customer_order_id) REFERENCES `order` (id)');
    #    $this->addSql('ALTER TABLE cart CHANGE status status INT DEFAULT 1 NOT NULL COMMENT \'Статус корзины\'');
    #    $this->addSql('ALTER TABLE cart_item CHANGE quantity quantity INT DEFAULT 1 NOT NULL COMMENT \'Кол-во товара\'');
      #$this->addSql('ALTER TABLE `order` DROP cart_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE order_item');
        $this->addSql('ALTER TABLE cart CHANGE status status INT NOT NULL');
        $this->addSql('ALTER TABLE cart_item CHANGE quantity quantity INT DEFAULT 1 NOT NULL COMMENT \'Кол-во \'');
        $this->addSql('ALTER TABLE `order` ADD cart_id INT NOT NULL');
    }
}
