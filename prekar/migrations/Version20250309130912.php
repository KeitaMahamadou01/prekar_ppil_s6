<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250309130912 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE abonnement (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
<<<<<<< HEAD
        $this->addSql('CREATE TABLE administrateur (id INT AUTO_INCREMENT NOT NULL, nom_administrateur VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, commission_forfaitaire INT DEFAULT NULL, sexe VARCHAR(255) NOT NULL, telephone VARCHAR(255) NOT NULL, adresse VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_NOM_ADMINISTRATEUR (nom_administrateur), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
=======

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        $this->addSql('CREATE TABLE administrateur_utilisateur (administrateur_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_E22FDE6C7EE5403C (administrateur_id), INDEX IDX_E22FDE6CFB88E14F (utilisateur_id), PRIMARY KEY(administrateur_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE favoris (id INT AUTO_INCREMENT NOT NULL, emprunteur_id INT DEFAULT NULL, offre_de_location_id INT DEFAULT NULL, INDEX IDX_8933C432F0840037 (emprunteur_id), INDEX IDX_8933C432CFA0EBA1 (offre_de_location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE juriste (id INT AUTO_INCREMENT NOT NULL, nom_juriste VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, sexe VARCHAR(255) NOT NULL, telephone VARCHAR(255) NOT NULL, adresse VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_NOM_JURISTE (nom_juriste), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE location (id INT AUTO_INCREMENT NOT NULL, id_offre_de_location_id INT NOT NULL, nom_utilisateur_id INT NOT NULL, nom_administrateur_id INT NOT NULL, nom_juriste_id INT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, tarif INT NOT NULL, km_parcourus INT NOT NULL, litige TINYINT(1) NOT NULL, INDEX IDX_5E9E89CBC3501A05 (id_offre_de_location_id), INDEX IDX_5E9E89CBECB301B6 (nom_utilisateur_id), INDEX IDX_5E9E89CB2B8512BC (nom_administrateur_id), INDEX IDX_5E9E89CB7A73478A (nom_juriste_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE offre_de_location (id INT AUTO_INCREMENT NOT NULL, id_voiture_id INT NOT NULL, nom_administrateur_id INT NOT NULL, debut_dispo DATE NOT NULL, fin_dispo DATE NOT NULL, prix_min INT NOT NULL, suspendue TINYINT(1) NOT NULL, garage VARCHAR(255) NOT NULL, livraison VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_613AC947A40B286D (id_voiture_id), INDEX IDX_613AC9472B8512BC (nom_administrateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE offre_de_location_emprunteur (offre_de_location_id INT NOT NULL, emprunteur_id INT NOT NULL, INDEX IDX_2AEC54C8CFA0EBA1 (offre_de_location_id), INDEX IDX_2AEC54C8F0840037 (emprunteur_id), PRIMARY KEY(offre_de_location_id, emprunteur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE permis (id INT AUTO_INCREMENT NOT NULL, nom_utilisateur_id INT NOT NULL, nom_administrateur_id INT NOT NULL, num_permis VARCHAR(255) NOT NULL, etat VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_17389453ECB301B6 (nom_utilisateur_id), INDEX IDX_173894532B8512BC (nom_administrateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE photo (id INT AUTO_INCREMENT NOT NULL, id_offre_de_location_id INT NOT NULL, chemin VARCHAR(255) NOT NULL, INDEX IDX_14B78418C3501A05 (id_offre_de_location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, abonnement_id INT DEFAULT NULL, nom_utilisateur VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(255) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, telephone VARCHAR(255) DEFAULT NULL, prenom VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, sexe VARCHAR(255) DEFAULT NULL, is_verified TINYINT(1) NOT NULL, type VARCHAR(255) NOT NULL, montant INT DEFAULT NULL, rib VARCHAR(255) DEFAULT NULL, INDEX IDX_1D1C63B3F1D74413 (abonnement_id), UNIQUE INDEX UNIQ_IDENTIFIER_NOM_UTILISATEUR (nom_utilisateur), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE voiture (id INT AUTO_INCREMENT NOT NULL, nom_utilisateur_id INT NOT NULL, marque VARCHAR(255) NOT NULL, modele VARCHAR(255) NOT NULL, immatriculation VARCHAR(255) NOT NULL, annee_mise_en_service DATE NOT NULL, nb_places INT NOT NULL, volume_coffre INT DEFAULT NULL, type_essence VARCHAR(255) NOT NULL, INDEX IDX_E9E2810FECB301B6 (nom_utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE administrateur_utilisateur ADD CONSTRAINT FK_E22FDE6C7EE5403C FOREIGN KEY (administrateur_id) REFERENCES administrateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE administrateur_utilisateur ADD CONSTRAINT FK_E22FDE6CFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432F0840037 FOREIGN KEY (emprunteur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432CFA0EBA1 FOREIGN KEY (offre_de_location_id) REFERENCES offre_de_location (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CBC3501A05 FOREIGN KEY (id_offre_de_location_id) REFERENCES offre_de_location (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CBECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB2B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB7A73478A FOREIGN KEY (nom_juriste_id) REFERENCES juriste (id)');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC947A40B286D FOREIGN KEY (id_voiture_id) REFERENCES voiture (id)');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9472B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('ALTER TABLE offre_de_location_emprunteur ADD CONSTRAINT FK_2AEC54C8CFA0EBA1 FOREIGN KEY (offre_de_location_id) REFERENCES offre_de_location (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE offre_de_location_emprunteur ADD CONSTRAINT FK_2AEC54C8F0840037 FOREIGN KEY (emprunteur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_17389453ECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894532B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
        $this->addSql('ALTER TABLE photo ADD CONSTRAINT FK_14B78418C3501A05 FOREIGN KEY (id_offre_de_location_id) REFERENCES offre_de_location (id)');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT FK_1D1C63B3F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id)');
        $this->addSql('ALTER TABLE voiture ADD CONSTRAINT FK_E9E2810FECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE administrateur_utilisateur DROP FOREIGN KEY FK_E22FDE6C7EE5403C');
        $this->addSql('ALTER TABLE administrateur_utilisateur DROP FOREIGN KEY FK_E22FDE6CFB88E14F');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432F0840037');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432CFA0EBA1');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CBC3501A05');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CBECB301B6');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB2B8512BC');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7A73478A');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC947A40B286D');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9472B8512BC');
        $this->addSql('ALTER TABLE offre_de_location_emprunteur DROP FOREIGN KEY FK_2AEC54C8CFA0EBA1');
        $this->addSql('ALTER TABLE offre_de_location_emprunteur DROP FOREIGN KEY FK_2AEC54C8F0840037');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_17389453ECB301B6');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894532B8512BC');
        $this->addSql('ALTER TABLE photo DROP FOREIGN KEY FK_14B78418C3501A05');
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B3F1D74413');
        $this->addSql('ALTER TABLE voiture DROP FOREIGN KEY FK_E9E2810FECB301B6');
        $this->addSql('DROP TABLE abonnement');
        $this->addSql('DROP TABLE administrateur');
        $this->addSql('DROP TABLE administrateur_utilisateur');
        $this->addSql('DROP TABLE favoris');
        $this->addSql('DROP TABLE juriste');
        $this->addSql('DROP TABLE location');
        $this->addSql('DROP TABLE offre_de_location');
        $this->addSql('DROP TABLE offre_de_location_emprunteur');
        $this->addSql('DROP TABLE permis');
        $this->addSql('DROP TABLE photo');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE voiture');
    }
}
