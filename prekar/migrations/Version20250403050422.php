<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250403050422 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE administrateur');
        $this->addSql('DROP TABLE administrateur_utilisateur');
        $this->addSql('DROP TABLE juriste');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7A73478A');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB2B8512BC');
        $this->addSql('DROP INDEX IDX_5E9E89CB2B8512BC ON location');
        $this->addSql('DROP INDEX IDX_5E9E89CB7A73478A ON location');
        $this->addSql('ALTER TABLE location DROP nom_administrateur_id, DROP nom_juriste_id, CHANGE terminer terminer TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB7B3CC7FD ON location (juriste_id)');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9472B8512BC');
        $this->addSql('DROP INDEX IDX_613AC9472B8512BC ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location DROP nom_administrateur_id');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9477EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_613AC9477EE5403C ON offre_de_location (administrateur_id)');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894532B8512BC');
        $this->addSql('DROP INDEX IDX_173894532B8512BC ON permis');
        $this->addSql('ALTER TABLE permis DROP nom_administrateur_id');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894537EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_173894537EE5403C ON permis (administrateur_id)');
        $this->addSql('ALTER TABLE utilisateur ADD photo_profil_filename VARCHAR(255) DEFAULT NULL, CHANGE roles roles JSON NOT NULL, CHANGE ban ban TINYINT(1) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE administrateur (id INT AUTO_INCREMENT NOT NULL, nom_administrateur VARCHAR(180) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, commission_forfaitaire INT DEFAULT NULL, sexe VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, adresse VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_IDENTIFIER_NOM_ADMINISTRATEUR (nom_administrateur), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE administrateur_utilisateur (administrateur_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_E22FDE6C7EE5403C (administrateur_id), INDEX IDX_E22FDE6CFB88E14F (utilisateur_id), PRIMARY KEY(administrateur_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE juriste (id INT AUTO_INCREMENT NOT NULL, nom_juriste VARCHAR(180) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, sexe VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, adresse VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_IDENTIFIER_NOM_JURISTE (nom_juriste), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7B3CC7FD');
        $this->addSql('DROP INDEX IDX_5E9E89CB7B3CC7FD ON location');
        $this->addSql('ALTER TABLE location ADD nom_administrateur_id INT NOT NULL, ADD nom_juriste_id INT NOT NULL, CHANGE terminer terminer TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB7A73478A FOREIGN KEY (nom_juriste_id) REFERENCES juriste (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB2B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB2B8512BC ON location (nom_administrateur_id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB7A73478A ON location (nom_juriste_id)');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9477EE5403C');
        $this->addSql('DROP INDEX IDX_613AC9477EE5403C ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location ADD nom_administrateur_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9472B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('CREATE INDEX IDX_613AC9472B8512BC ON offre_de_location (nom_administrateur_id)');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894537EE5403C');
        $this->addSql('DROP INDEX IDX_173894537EE5403C ON permis');
        $this->addSql('ALTER TABLE permis ADD nom_administrateur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894532B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('CREATE INDEX IDX_173894532B8512BC ON permis (nom_administrateur_id)');
        $this->addSql('ALTER TABLE utilisateur DROP photo_profil_filename, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\', CHANGE ban ban TINYINT(1) DEFAULT 0');
    }
}
