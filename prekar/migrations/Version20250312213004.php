<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250312213004 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE administrateur CHANGE roles roles JSON NOT NULL');
        $this->addSql('ALTER TABLE juriste CHANGE roles roles JSON NOT NULL');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_17389453ECB301B6');
        $this->addSql('ALTER TABLE permis ADD photo VARCHAR(255) DEFAULT NULL, CHANGE nom_administrateur_id nom_administrateur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_17389453ECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE administrateur CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
        $this->addSql('ALTER TABLE juriste CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_17389453ECB301B6');
        $this->addSql('ALTER TABLE permis DROP photo, CHANGE nom_administrateur_id nom_administrateur_id INT NOT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_17389453ECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }
}
