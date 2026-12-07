<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207155634 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE shifts (id INT UNSIGNED AUTO_INCREMENT NOT NULL, title VARCHAR(60) NOT NULL, location VARCHAR(60) NOT NULL, coordinator VARCHAR(60) NOT NULL, start_time DATETIME NOT NULL, end_time DATETIME NOT NULL, capacity SMALLINT NOT NULL, reserved_spots SMALLINT NOT NULL, min_age SMALLINT NOT NULL, active TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT UNSIGNED AUTO_INCREMENT NOT NULL, first_name VARCHAR(40) NOT NULL, last_name VARCHAR(40) NOT NULL, email VARCHAR(255) NOT NULL, phone_number VARCHAR(20) NOT NULL, birth_date DATE NOT NULL, shirt_size LONGTEXT NOT NULL, experience LONGTEXT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_shift (user_id INT UNSIGNED NOT NULL, shift_id INT UNSIGNED NOT NULL, INDEX IDX_47C9C01DA76ED395 (user_id), INDEX IDX_47C9C01DBB70BC0E (shift_id), PRIMARY KEY (user_id, shift_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE user_shift ADD CONSTRAINT FK_47C9C01DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_shift ADD CONSTRAINT FK_47C9C01DBB70BC0E FOREIGN KEY (shift_id) REFERENCES shifts (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_shift DROP FOREIGN KEY FK_47C9C01DA76ED395');
        $this->addSql('ALTER TABLE user_shift DROP FOREIGN KEY FK_47C9C01DBB70BC0E');
        $this->addSql('DROP TABLE shifts');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE user_shift');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
