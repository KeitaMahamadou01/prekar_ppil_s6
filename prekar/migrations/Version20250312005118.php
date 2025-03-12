<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250312005118 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
           $this->addSql('CREATE TABLE administrateur_utilisateur (administrateur_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_E22FDE6C7EE5403C (administrateur_id), INDEX IDX_E22FDE6CFB88E14F (utilisateur_id), PRIMARY KEY(administrateur_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
           $this->addSql('CREATE TABLE offre_de_location (id INT AUTO_INCREMENT NOT NULL, debut_dispo DATE NOT NULL, fin_dispo DATE NOT NULL, prix_min INT NOT NULL, suspendue TINYINT(1) NOT NULL, garage VARCHAR(255) NOT NULL, livraison VARCHAR(255) NOT NULL, id_voiture_id INT NOT NULL, nom_administrateur_id INT NOT NULL, UNIQUE INDEX UNIQ_613AC947A40B286D (id_voiture_id), INDEX IDX_613AC9472B8512BC (nom_administrateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
           $this->addSql('CREATE TABLE offre_de_location_emprunteur (offre_de_location_id INT NOT NULL, emprunteur_id INT NOT NULL, INDEX IDX_2AEC54C8CFA0EBA1 (offre_de_location_id), INDEX IDX_2AEC54C8F0840037 (emprunteur_id), PRIMARY KEY(offre_de_location_id, emprunteur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
           $this->addSql('CREATE TABLE permis (id INT AUTO_INCREMENT NOT NULL, num_permis VARCHAR(255) NOT NULL, etat VARCHAR(255) NOT NULL, nom_utilisateur_id INT NOT NULL, nom_administrateur_id INT NOT NULL, UNIQUE INDEX UNIQ_17389453ECB301B6 (nom_utilisateur_id), INDEX IDX_173894532B8512BC (nom_administrateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
           $this->addSql('CREATE TABLE photo (id INT AUTO_INCREMENT NOT NULL, chemin VARCHAR(255) NOT NULL, id_offre_de_location_id INT NOT NULL, INDEX IDX_14B78418C3501A05 (id_offre_de_location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
           $this->addSql('ALTER TABLE administrateur_utilisateur ADD CONSTRAINT FK_E22FDE6C7EE5403C FOREIGN KEY (administrateur_id) REFERENCES administrateur (id) ON DELETE CASCADE');
           $this->addSql('ALTER TABLE administrateur_utilisateur ADD CONSTRAINT FK_E22FDE6CFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
           $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC947A40B286D FOREIGN KEY (id_voiture_id) REFERENCES voiture (id)');
           $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9472B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
           $this->addSql('ALTER TABLE offre_de_location_emprunteur ADD CONSTRAINT FK_2AEC54C8CFA0EBA1 FOREIGN KEY (offre_de_location_id) REFERENCES offre_de_location (id) ON DELETE CASCADE');
           $this->addSql('ALTER TABLE offre_de_location_emprunteur ADD CONSTRAINT FK_2AEC54C8F0840037 FOREIGN KEY (emprunteur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
           $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_17389453ECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
           $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894532B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
           $this->addSql('ALTER TABLE photo ADD CONSTRAINT FK_14B78418C3501A05 FOREIGN KEY (id_offre_de_location_id) REFERENCES offre_de_location (id)');
           $this->addSql('ALTER TABLE OffreDeLocation DROP FOREIGN KEY OffreDeLocation_ibfk_1');
           $this->addSql('ALTER TABLE OffreDeLocation DROP FOREIGN KEY OffreDeLocation_ibfk_2');
           $this->addSql('ALTER TABLE souscrit DROP FOREIGN KEY souscrit_ibfk_1');
           $this->addSql('ALTER TABLE souscrit DROP FOREIGN KEY souscrit_ibfk_2');
           $this->addSql('ALTER TABLE Loueur DROP FOREIGN KEY Loueur_ibfk_1');
           $this->addSql('ALTER TABLE Emprunteur DROP FOREIGN KEY Emprunteur_ibfk_1');
           $this->addSql('DROP TABLE OffreDeLocation');
           $this->addSql('DROP TABLE souscrit');
           $this->addSql('DROP TABLE Loueur');
           $this->addSql('DROP TABLE Emprunteur');
           $this->addSql('ALTER TABLE Abonnement MODIFY Id_Abonnement INT NOT NULL');
           $this->addSql('DROP INDEX `primary` ON Abonnement');
           $this->addSql('ALTER TABLE Abonnement ADD date_debut DATE NOT NULL, ADD date_fin DATE NOT NULL, DROP dateDebut, DROP dateFin, CHANGE type type VARCHAR(255) NOT NULL, CHANGE Id_Abonnement id INT AUTO_INCREMENT NOT NULL');
           $this->addSql('ALTER TABLE Abonnement ADD PRIMARY KEY (id)');
           $this->addSql('ALTER TABLE Administrateur ADD id INT AUTO_INCREMENT NOT NULL, ADD nom_administrateur VARCHAR(180) NOT NULL, ADD roles JSON NOT NULL, ADD password VARCHAR(255) NOT NULL, DROP nom_Utilisateur, DROP nom, DROP motDePasse, CHANGE prenom prenom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) NOT NULL, CHANGE sexe sexe VARCHAR(255) NOT NULL, CHANGE telephone telephone VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE commissionForfaitaire commission_forfaitaire INT DEFAULT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (id)');
           $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_NOM_ADMINISTRATEUR ON Administrateur (nom_administrateur)');
           $this->addSql('ALTER TABLE Favoris DROP FOREIGN KEY Favoris_ibfk_1');
           $this->addSql('ALTER TABLE Favoris DROP FOREIGN KEY Favoris_ibfk_2');
           $this->addSql('DROP INDEX nom_Utilisateur ON Favoris');
           $this->addSql('DROP INDEX IDX_468EFDAE8D2C7377 ON Favoris');
           $this->addSql('ALTER TABLE Favoris ADD id INT AUTO_INCREMENT NOT NULL, ADD emprunteur_id INT DEFAULT NULL, ADD offre_de_location_id INT DEFAULT NULL, DROP Id_OffreDeLocation, DROP nom_Utilisateur, DROP PRIMARY KEY, ADD PRIMARY KEY (id)');
           $this->addSql('ALTER TABLE Favoris ADD CONSTRAINT FK_8933C432F0840037 FOREIGN KEY (emprunteur_id) REFERENCES utilisateur (id)');
           $this->addSql('ALTER TABLE Favoris ADD CONSTRAINT FK_8933C432CFA0EBA1 FOREIGN KEY (offre_de_location_id) REFERENCES offre_de_location (id)');
           $this->addSql('CREATE INDEX IDX_8933C432F0840037 ON Favoris (emprunteur_id)');
           $this->addSql('CREATE INDEX IDX_8933C432CFA0EBA1 ON Favoris (offre_de_location_id)');
           $this->addSql('ALTER TABLE Juriste ADD id INT AUTO_INCREMENT NOT NULL, ADD nom_juriste VARCHAR(180) NOT NULL, ADD roles JSON NOT NULL, ADD password VARCHAR(255) NOT NULL, DROP nom_Utilisateur, DROP nom, DROP motDePasse, CHANGE prenom prenom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) NOT NULL, CHANGE sexe sexe VARCHAR(255) NOT NULL, CHANGE telephone telephone VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (id)');
           $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_NOM_JURISTE ON Juriste (nom_juriste)');
           $this->addSql('ALTER TABLE Location MODIFY Id_Location INT NOT NULL');
           $this->addSql('ALTER TABLE Location DROP FOREIGN KEY Location_ibfk_1');
           $this->addSql('ALTER TABLE Location DROP FOREIGN KEY Location_ibfk_2');
           $this->addSql('ALTER TABLE Location DROP FOREIGN KEY Location_ibfk_3');
           $this->addSql('ALTER TABLE Location DROP FOREIGN KEY Location_ibfk_4');
           $this->addSql('DROP INDEX Id_OffreDeLocation ON Location');
           $this->addSql('DROP INDEX nom_Utilisateur_2 ON Location');
           $this->addSql('DROP INDEX nom_Utilisateur_1 ON Location');
           $this->addSql('DROP INDEX nom_Utilisateur ON Location');
           $this->addSql('DROP INDEX `primary` ON Location');
           $this->addSql('ALTER TABLE Location ADD date_debut DATE NOT NULL, ADD date_fin DATE NOT NULL, ADD km_parcourus INT NOT NULL, ADD id_offre_de_location_id INT NOT NULL, ADD nom_utilisateur_id INT NOT NULL, ADD nom_administrateur_id INT NOT NULL, ADD nom_juriste_id INT NOT NULL, DROP dateDebut, DROP dateFin, DROP kmParcourus, DROP nom_Utilisateur, DROP nom_Utilisateur_1, DROP nom_Utilisateur_2, DROP Id_OffreDeLocation, CHANGE tarif tarif INT NOT NULL, CHANGE litige litige TINYINT(1) NOT NULL, CHANGE Id_Location id INT AUTO_INCREMENT NOT NULL');
           $this->addSql('ALTER TABLE Location ADD CONSTRAINT FK_5E9E89CBC3501A05 FOREIGN KEY (id_offre_de_location_id) REFERENCES offre_de_location (id)');
           $this->addSql('ALTER TABLE Location ADD CONSTRAINT FK_5E9E89CBECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
           $this->addSql('ALTER TABLE Location ADD CONSTRAINT FK_5E9E89CB2B8512BC FOREIGN KEY (nom_administrateur_id) REFERENCES administrateur (id)');
           $this->addSql('ALTER TABLE Location ADD CONSTRAINT FK_5E9E89CB7A73478A FOREIGN KEY (nom_juriste_id) REFERENCES juriste (id)');
           $this->addSql('CREATE INDEX IDX_5E9E89CBC3501A05 ON Location (id_offre_de_location_id)');
           $this->addSql('CREATE INDEX IDX_5E9E89CBECB301B6 ON Location (nom_utilisateur_id)');
           $this->addSql('CREATE INDEX IDX_5E9E89CB2B8512BC ON Location (nom_administrateur_id)');
           $this->addSql('CREATE INDEX IDX_5E9E89CB7A73478A ON Location (nom_juriste_id)');
           $this->addSql('ALTER TABLE Location ADD PRIMARY KEY (id)');
           $this->addSql('ALTER TABLE Utilisateur ADD id INT AUTO_INCREMENT NOT NULL, ADD roles JSON NOT NULL, ADD password VARCHAR(255) NOT NULL, ADD is_verified TINYINT(1) NOT NULL, ADD abonnement_id INT DEFAULT NULL, ADD type VARCHAR(255) NOT NULL, ADD montant INT DEFAULT NULL, ADD rib VARCHAR(255) DEFAULT NULL, DROP motsDePasse, CHANGE nom_Utilisateur nom_utilisateur VARCHAR(180) NOT NULL, CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE telephone telephone VARCHAR(255) DEFAULT NULL, CHANGE prenom prenom VARCHAR(255) DEFAULT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE sexe sexe VARCHAR(255) DEFAULT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (id)');
           $this->addSql('ALTER TABLE Utilisateur ADD CONSTRAINT FK_1D1C63B3F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id)');
           $this->addSql('CREATE INDEX IDX_1D1C63B3F1D74413 ON Utilisateur (abonnement_id)');
           $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_NOM_UTILISATEUR ON Utilisateur (nom_utilisateur)');
           $this->addSql('ALTER TABLE Voiture MODIFY Id_Voiture INT NOT NULL');
           $this->addSql('ALTER TABLE Voiture DROP FOREIGN KEY Voiture_ibfk_1');
           $this->addSql('DROP INDEX nom_Utilisateur ON Voiture');
           $this->addSql('DROP INDEX `primary` ON Voiture');
           $this->addSql('ALTER TABLE Voiture ADD annee_mise_en_service DATE NOT NULL, ADD nb_places INT NOT NULL, ADD volume_coffre INT DEFAULT NULL, ADD type_essence VARCHAR(255) NOT NULL, ADD nom_utilisateur_id INT NOT NULL, DROP anneeMiseEnServic, DROP nbPlaces, DROP volumeCoffre, DROP typeEssence, DROP nom_Utilisateur, CHANGE marque marque VARCHAR(255) NOT NULL, CHANGE modele modele VARCHAR(255) NOT NULL, CHANGE immatriculation immatriculation VARCHAR(255) NOT NULL, CHANGE Id_Voiture id INT AUTO_INCREMENT NOT NULL');
           $this->addSql('ALTER TABLE Voiture ADD CONSTRAINT FK_E9E2810FECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id)');
           $this->addSql('CREATE INDEX IDX_E9E2810FECB301B6 ON Voiture (nom_utilisateur_id)');
           $this->addSql('ALTER TABLE Voiture ADD PRIMARY KEY (id)');
       }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE OffreDeLocation (Id_OffreDeLocation INT AUTO_INCREMENT NOT NULL, debutDispo DATE NOT NULL, finDispo VARCHAR(50) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, prixMin INT NOT NULL, suspendue INT DEFAULT NULL, nom_Utilisateur VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, Id_Voiture INT NOT NULL, INDEX nom_Utilisateur (nom_Utilisateur), UNIQUE INDEX Id_Voiture (Id_Voiture), PRIMARY KEY(Id_OffreDeLocation)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE souscrit (nom_Utilisateur VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, Id_Abonnement INT NOT NULL, INDEX Id_Abonnement (Id_Abonnement), INDEX IDX_422FF26355E0477B (nom_Utilisateur), PRIMARY KEY(nom_Utilisateur, Id_Abonnement)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE Loueur (nom_Utilisateur VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, montant INT DEFAULT NULL, rib VARCHAR(55) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, PRIMARY KEY(nom_Utilisateur)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE Emprunteur (nom_Utilisateur VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, PRIMARY KEY(nom_Utilisateur)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE OffreDeLocation ADD CONSTRAINT OffreDeLocation_ibfk_1 FOREIGN KEY (nom_Utilisateur) REFERENCES Administrateur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE OffreDeLocation ADD CONSTRAINT OffreDeLocation_ibfk_2 FOREIGN KEY (Id_Voiture) REFERENCES Voiture (Id_Voiture) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE souscrit ADD CONSTRAINT souscrit_ibfk_1 FOREIGN KEY (nom_Utilisateur) REFERENCES Utilisateur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE souscrit ADD CONSTRAINT souscrit_ibfk_2 FOREIGN KEY (Id_Abonnement) REFERENCES Abonnement (Id_Abonnement) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE Loueur ADD CONSTRAINT Loueur_ibfk_1 FOREIGN KEY (nom_Utilisateur) REFERENCES Utilisateur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE Emprunteur ADD CONSTRAINT Emprunteur_ibfk_1 FOREIGN KEY (nom_Utilisateur) REFERENCES Utilisateur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE administrateur_utilisateur DROP FOREIGN KEY FK_E22FDE6C7EE5403C');
        $this->addSql('ALTER TABLE administrateur_utilisateur DROP FOREIGN KEY FK_E22FDE6CFB88E14F');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC947A40B286D');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9472B8512BC');
        $this->addSql('ALTER TABLE offre_de_location_emprunteur DROP FOREIGN KEY FK_2AEC54C8CFA0EBA1');
        $this->addSql('ALTER TABLE offre_de_location_emprunteur DROP FOREIGN KEY FK_2AEC54C8F0840037');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_17389453ECB301B6');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894532B8512BC');
        $this->addSql('ALTER TABLE photo DROP FOREIGN KEY FK_14B78418C3501A05');
        $this->addSql('DROP TABLE administrateur_utilisateur');
        $this->addSql('DROP TABLE offre_de_location');
        $this->addSql('DROP TABLE offre_de_location_emprunteur');
        $this->addSql('DROP TABLE permis');
        $this->addSql('DROP TABLE photo');
        $this->addSql('ALTER TABLE location MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CBC3501A05');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CBECB301B6');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB2B8512BC');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7A73478A');
        $this->addSql('DROP INDEX IDX_5E9E89CBC3501A05 ON location');
        $this->addSql('DROP INDEX IDX_5E9E89CBECB301B6 ON location');
        $this->addSql('DROP INDEX IDX_5E9E89CB2B8512BC ON location');
        $this->addSql('DROP INDEX IDX_5E9E89CB7A73478A ON location');
        $this->addSql('DROP INDEX `PRIMARY` ON location');
        $this->addSql('ALTER TABLE location ADD dateDebut VARCHAR(50) NOT NULL, ADD dateFin VARCHAR(50) NOT NULL, ADD kmParcourus INT NOT NULL, ADD nom_Utilisateur VARCHAR(50) NOT NULL, ADD nom_Utilisateur_1 VARCHAR(50) NOT NULL, ADD nom_Utilisateur_2 VARCHAR(50) NOT NULL, ADD Id_OffreDeLocation INT NOT NULL, DROP date_debut, DROP date_fin, DROP km_parcourus, DROP id_offre_de_location_id, DROP nom_utilisateur_id, DROP nom_administrateur_id, DROP nom_juriste_id, CHANGE tarif tarif FLOAT NOT NULL, CHANGE litige litige INT NOT NULL, CHANGE id Id_Location INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT Location_ibfk_1 FOREIGN KEY (nom_Utilisateur) REFERENCES Emprunteur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT Location_ibfk_2 FOREIGN KEY (nom_Utilisateur_1) REFERENCES Administrateur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT Location_ibfk_3 FOREIGN KEY (nom_Utilisateur_2) REFERENCES Juriste (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT Location_ibfk_4 FOREIGN KEY (Id_OffreDeLocation) REFERENCES OffreDeLocation (Id_OffreDeLocation) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX Id_OffreDeLocation ON location (Id_OffreDeLocation)');
        $this->addSql('CREATE INDEX nom_Utilisateur_2 ON location (nom_Utilisateur_2)');
        $this->addSql('CREATE INDEX nom_Utilisateur_1 ON location (nom_Utilisateur_1)');
        $this->addSql('CREATE INDEX nom_Utilisateur ON location (nom_Utilisateur)');
        $this->addSql('ALTER TABLE location ADD PRIMARY KEY (Id_Location)');
        $this->addSql('ALTER TABLE abonnement MODIFY id INT NOT NULL');
        $this->addSql('DROP INDEX `PRIMARY` ON abonnement');
        $this->addSql('ALTER TABLE abonnement ADD dateDebut VARCHAR(50) NOT NULL, ADD dateFin VARCHAR(50) NOT NULL, DROP date_debut, DROP date_fin, CHANGE type type VARCHAR(50) DEFAULT NULL, CHANGE id Id_Abonnement INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE abonnement ADD PRIMARY KEY (Id_Abonnement)');
        $this->addSql('ALTER TABLE juriste MODIFY id INT NOT NULL');
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NOM_JURISTE ON juriste');
        $this->addSql('DROP INDEX `PRIMARY` ON juriste');
        $this->addSql('ALTER TABLE juriste ADD nom_Utilisateur VARCHAR(50) NOT NULL, ADD nom VARCHAR(50) DEFAULT NULL, ADD motDePasse VARCHAR(50) DEFAULT NULL, DROP id, DROP nom_juriste, DROP roles, DROP password, CHANGE prenom prenom VARCHAR(50) DEFAULT NULL, CHANGE email email VARCHAR(50) DEFAULT NULL, CHANGE sexe sexe VARCHAR(50) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE adresse adresse VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE juriste ADD PRIMARY KEY (nom_Utilisateur)');
        $this->addSql('ALTER TABLE administrateur MODIFY id INT NOT NULL');
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NOM_ADMINISTRATEUR ON administrateur');
        $this->addSql('DROP INDEX `PRIMARY` ON administrateur');
        $this->addSql('ALTER TABLE administrateur ADD nom_Utilisateur VARCHAR(50) NOT NULL, ADD nom VARCHAR(50) DEFAULT NULL, ADD motDePasse VARCHAR(50) DEFAULT NULL, DROP id, DROP nom_administrateur, DROP roles, DROP password, CHANGE prenom prenom VARCHAR(50) DEFAULT NULL, CHANGE email email VARCHAR(50) DEFAULT NULL, CHANGE sexe sexe VARCHAR(50) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE adresse adresse VARCHAR(50) DEFAULT NULL, CHANGE commission_forfaitaire commissionForfaitaire INT DEFAULT NULL');
        $this->addSql('ALTER TABLE administrateur ADD PRIMARY KEY (nom_Utilisateur)');
        $this->addSql('ALTER TABLE utilisateur MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B3F1D74413');
        $this->addSql('DROP INDEX IDX_1D1C63B3F1D74413 ON utilisateur');
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NOM_UTILISATEUR ON utilisateur');
        $this->addSql('DROP INDEX `PRIMARY` ON utilisateur');
        $this->addSql('ALTER TABLE utilisateur ADD motsDePasse VARCHAR(50) DEFAULT NULL, DROP id, DROP roles, DROP password, DROP is_verified, DROP abonnement_id, DROP type, DROP montant, DROP rib, CHANGE nom_utilisateur nom_Utilisateur VARCHAR(50) NOT NULL, CHANGE nom nom VARCHAR(50) DEFAULT NULL, CHANGE adresse adresse VARCHAR(50) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE prenom prenom VARCHAR(50) DEFAULT NULL, CHANGE email email VARCHAR(50) DEFAULT NULL, CHANGE sexe sexe VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE utilisateur ADD PRIMARY KEY (nom_Utilisateur)');
        $this->addSql('ALTER TABLE voiture MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE voiture DROP FOREIGN KEY FK_E9E2810FECB301B6');
        $this->addSql('DROP INDEX IDX_E9E2810FECB301B6 ON voiture');
        $this->addSql('DROP INDEX `PRIMARY` ON voiture');
        $this->addSql('ALTER TABLE voiture ADD nbPlaces INT DEFAULT NULL, ADD volumeCoffre VARCHAR(50) DEFAULT NULL, ADD typeEssence VARCHAR(50) DEFAULT NULL, ADD nom_Utilisateur VARCHAR(50) NOT NULL, DROP annee_mise_en_service, DROP nb_places, DROP type_essence, DROP nom_utilisateur_id, CHANGE marque marque VARCHAR(50) DEFAULT NULL, CHANGE modele modele VARCHAR(50) DEFAULT NULL, CHANGE immatriculation immatriculation VARCHAR(50) NOT NULL, CHANGE id Id_Voiture INT AUTO_INCREMENT NOT NULL, CHANGE volume_coffre anneeMiseEnServic INT DEFAULT NULL');
        $this->addSql('ALTER TABLE voiture ADD CONSTRAINT Voiture_ibfk_1 FOREIGN KEY (nom_Utilisateur) REFERENCES Loueur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX nom_Utilisateur ON voiture (nom_Utilisateur)');
        $this->addSql('ALTER TABLE voiture ADD PRIMARY KEY (Id_Voiture)');
        $this->addSql('ALTER TABLE favoris MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432F0840037');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432CFA0EBA1');
        $this->addSql('DROP INDEX IDX_8933C432F0840037 ON favoris');
        $this->addSql('DROP INDEX IDX_8933C432CFA0EBA1 ON favoris');
        $this->addSql('DROP INDEX `PRIMARY` ON favoris');
        $this->addSql('ALTER TABLE favoris ADD Id_OffreDeLocation INT NOT NULL, ADD nom_Utilisateur VARCHAR(50) NOT NULL, DROP id, DROP emprunteur_id, DROP offre_de_location_id');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT Favoris_ibfk_1 FOREIGN KEY (Id_OffreDeLocation) REFERENCES OffreDeLocation (Id_OffreDeLocation) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT Favoris_ibfk_2 FOREIGN KEY (nom_Utilisateur) REFERENCES Emprunteur (nom_Utilisateur) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX nom_Utilisateur ON favoris (nom_Utilisateur)');
        $this->addSql('CREATE INDEX IDX_468EFDAE8D2C7377 ON favoris (Id_OffreDeLocation)');
        $this->addSql('ALTER TABLE favoris ADD PRIMARY KEY (Id_OffreDeLocation, nom_Utilisateur)');
    }
}
