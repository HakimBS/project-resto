<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250510000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création du schéma initial Tabouna Express (MySQL)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE user (
            id INT AUTO_INCREMENT NOT NULL,
            email VARCHAR(180) NOT NULL,
            roles JSON NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) DEFAULT NULL,
            address VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            is_verified TINYINT(1) NOT NULL DEFAULT 0,
            UNIQUE INDEX UNIQ_EMAIL (email),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        $this->addSql('CREATE TABLE category (
            id INT AUTO_INCREMENT NOT NULL,
            name VARCHAR(50) NOT NULL,
            slug VARCHAR(50) NOT NULL,
            icon VARCHAR(10) DEFAULT NULL,
            sort_order INT NOT NULL DEFAULT 0,
            UNIQUE INDEX UNIQ_NAME (name),
            UNIQUE INDEX UNIQ_SLUG (slug),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        $this->addSql('CREATE TABLE dish (
            id INT AUTO_INCREMENT NOT NULL,
            category_id INT NOT NULL,
            name VARCHAR(150) NOT NULL,
            description LONGTEXT NOT NULL,
            price NUMERIC(8,3) NOT NULL,
            image_url VARCHAR(255) DEFAULT NULL,
            badge VARCHAR(50) DEFAULT NULL,
            rating NUMERIC(3,1) DEFAULT NULL,
            review_count INT DEFAULT NULL,
            is_available TINYINT(1) NOT NULL DEFAULT 1,
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            sort_order INT NOT NULL DEFAULT 0,
            INDEX IDX_CATEGORY (category_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        $this->addSql('CREATE TABLE `order` (
            id INT AUTO_INCREMENT NOT NULL,
            customer_id INT NOT NULL,
            reference VARCHAR(30) NOT NULL,
            status VARCHAR(30) NOT NULL DEFAULT "pending",
            total NUMERIC(10,3) NOT NULL,
            delivery_address VARCHAR(255) NOT NULL,
            payment_method VARCHAR(20) NOT NULL DEFAULT "cash",
            notes LONGTEXT DEFAULT NULL,
            promo_code VARCHAR(255) DEFAULT NULL,
            discount NUMERIC(5,2) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            UNIQUE INDEX UNIQ_REFERENCE (reference),
            INDEX IDX_CUSTOMER (customer_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        $this->addSql('CREATE TABLE order_item (
            id INT AUTO_INCREMENT NOT NULL,
            order_id INT NOT NULL,
            dish_id INT NOT NULL,
            quantity INT NOT NULL,
            unit_price NUMERIC(8,3) NOT NULL,
            INDEX IDX_ORDER (order_id),
            INDEX IDX_DISH (dish_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        $this->addSql('ALTER TABLE dish ADD CONSTRAINT FK_DISH_CATEGORY 
            FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE `order` ADD CONSTRAINT FK_ORDER_USER 
            FOREIGN KEY (customer_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_ITEM_ORDER 
            FOREIGN KEY (order_id) REFERENCES `order` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_ITEM_DISH 
            FOREIGN KEY (dish_id) REFERENCES dish (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE order_item DROP FOREIGN KEY FK_ITEM_ORDER');
        $this->addSql('ALTER TABLE order_item DROP FOREIGN KEY FK_ITEM_DISH');
        $this->addSql('ALTER TABLE `order` DROP FOREIGN KEY FK_ORDER_USER');
        $this->addSql('ALTER TABLE dish DROP FOREIGN KEY FK_DISH_CATEGORY');
        $this->addSql('DROP TABLE IF EXISTS order_item');
        $this->addSql('DROP TABLE IF EXISTS `order`');
        $this->addSql('DROP TABLE IF EXISTS dish');
        $this->addSql('DROP TABLE IF EXISTS category');
        $this->addSql('DROP TABLE IF EXISTS user');
    }
}