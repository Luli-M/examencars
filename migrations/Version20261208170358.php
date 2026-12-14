<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208170358 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE image_voiture (id INT AUTO_INCREMENT NOT NULL, url VARCHAR(255) NOT NULL, voiture_id INT NOT NULL, INDEX IDX_7CF2D6D3181A8BA (voiture_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE image_voiture ADD CONSTRAINT FK_7CF2D6D3181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE image_voiture DROP FOREIGN KEY FK_7CF2D6D3181A8BA');
        $this->addSql('DROP TABLE image_voiture');
    }
}
