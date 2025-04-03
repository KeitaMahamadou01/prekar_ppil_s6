<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250402222634 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE conversation (id INT AUTO_INCREMENT NOT NULL, sujet VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, statut VARCHAR(255) DEFAULT NULL, createur_id INT NOT NULL, INDEX IDX_8A8E26E973A201E5 (createur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE conversation_utilisateur (conversation_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_F3031EC39AC0396 (conversation_id), INDEX IDX_F3031EC3FB88E14F (utilisateur_id), PRIMARY KEY(conversation_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE litige (id INT AUTO_INCREMENT NOT NULL, texte_explicatif LONGTEXT DEFAULT NULL, regler TINYINT(1) DEFAULT NULL, juriste_id INT DEFAULT NULL, location_id INT DEFAULT NULL, INDEX IDX_EEE9D46D7B3CC7FD (juriste_id), INDEX IDX_EEE9D46D64D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE message (id INT AUTO_INCREMENT NOT NULL, contenu VARCHAR(255) NOT NULL, lu TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, expediteur_id INT NOT NULL, destinataire_id INT NOT NULL, conversation_id INT NOT NULL, INDEX IDX_B6BD307F10335F61 (expediteur_id), INDEX IDX_B6BD307FA4F84F6E (destinataire_id), INDEX IDX_B6BD307F9AC0396 (conversation_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE conversation ADD CONSTRAINT FK_8A8E26E973A201E5 FOREIGN KEY (createur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE conversation_utilisateur ADD CONSTRAINT FK_F3031EC39AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE conversation_utilisateur ADD CONSTRAINT FK_F3031EC3FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D64D218E FOREIGN KEY (location_id) REFERENCES location (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F10335F61 FOREIGN KEY (expediteur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307FA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F9AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id)');
        $this->addSql('ALTER TABLE administrateur_utilisateur DROP FOREIGN KEY FK_E22FDE6C7EE5403C');
        $this->addSql('ALTER TABLE administrateur_utilisateur DROP FOREIGN KEY FK_E22FDE6CFB88E14F');
        $this->addSql('DROP TABLE administrateur');
        $this->addSql('DROP TABLE administrateur_utilisateur');
        $this->addSql('DROP TABLE juriste');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7A73478A');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB2B8512BC');
        $this->addSql('DROP INDEX IDX_5E9E89CB2B8512BC ON location');
        $this->addSql('DROP INDEX IDX_5E9E89CB7A73478A ON location');
        $this->addSql('ALTER TABLE location ADD terminer TINYINT(1) NOT NULL, ADD juriste_id INT DEFAULT NULL, DROP nom_administrateur_id, DROP nom_juriste_id');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB7B3CC7FD ON location (juriste_id)');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9472B8512BC');
        $this->addSql('DROP INDEX IDX_613AC9472B8512BC ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location ADD administrateur_id INT DEFAULT NULL, DROP nom_administrateur_id');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9477EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_613AC9477EE5403C ON offre_de_location (administrateur_id)');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894532B8512BC');
        $this->addSql('DROP INDEX IDX_173894532B8512BC ON permis');
        $this->addSql('ALTER TABLE permis CHANGE nom_administrateur_id administrateur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894537EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_173894537EE5403C ON permis (administrateur_id)');
        $this->addSql('ALTER TABLE utilisateur ADD ban TINYINT(1) DEFAULT NULL, CHANGE roles roles JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE administrateur (id INT AUTO_INCREMENT NOT NULL, nom_administrateur VARCHAR(180) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, commission_forfaitaire INT DEFAULT NULL, sexe VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, adresse VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_IDENTIFIER_NOM_ADMINISTRATEUR (nom_administrateur), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE administrateur_utilisateur (administrateur_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_E22FDE6C7EE5403C (administrateur_id), INDEX IDX_E22FDE6CFB88E14F (utilisateur_id), PRIMARY KEY(administrateur_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE juriste (id INT AUTO_INCREMENT NOT NULL, nom_juriste VARCHAR(180) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, prenom VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, sexe VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, telephone VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, adresse VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_IDENTIFIER_NOM_JURISTE (nom_juriste), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE administrateur_utilisateur ADD CONSTRAINT FK_E22FDE6C7EE5403C FOREIGN KEY (administrateur_id) REFERENCES administrateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE administrateur_utilisateur ADD CONSTRAINT FK_E22FDE6CFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE conversation DROP FOREIGN KEY FK_8A8E26E973A201E5');
        $this->addSql('ALTER TABLE conversation_utilisateur DROP FOREIGN KEY FK_F3031EC39AC0396');
        $this->addSql('ALTER TABLE conversation_utilisateur DROP FOREIGN KEY FK_F3031EC3FB88E14F');
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D7B3CC7FD');
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D64D218E');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F10335F61');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307FA4F84F6E');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F9AC0396');
        $this->addSql('DROP TABLE conversation');
        $this->addSql('DROP TABLE conversation_utilisateur');
        $this->addSql('DROP TABLE litige');
        $this->addSql('DROP TABLE message');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7B3CC7FD');
        $this->addSql('DROP INDEX IDX_5E9E89CB7B3CC7FD ON location');
        $this->addSql('ALTER TABLE location ADD nom_administrateur_id INT NOT NULL, ADD nom_juriste_id INT NOT NULL, DROP terminer, DROP juriste_id');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB7A73478A FOREIGN KEY (nom_juriste_id) REFERENCES juriste (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB2B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB2B8512BC ON location (nom_administrateur_id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB7A73478A ON location (nom_juriste_id)');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9477EE5403C');
        $this->addSql('DROP INDEX IDX_613AC9477EE5403C ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location ADD nom_administrateur_id INT NOT NULL, DROP administrateur_id');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9472B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('CREATE INDEX IDX_613AC9472B8512BC ON offre_de_location (nom_administrateur_id)');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894537EE5403C');
        $this->addSql('DROP INDEX IDX_173894537EE5403C ON permis');
        $this->addSql('ALTER TABLE permis CHANGE administrateur_id nom_administrateur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894532B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('CREATE INDEX IDX_173894532B8512BC ON permis (nom_administrateur_id)');
        $this->addSql('ALTER TABLE utilisateur DROP ban, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }
}
