<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313082940 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE avis (id INT AUTO_INCREMENT NOT NULL, utilisateur_id INT DEFAULT NULL, avis VARCHAR(255) NOT NULL, note INT NOT NULL, INDEX IDX_8F91ABF0FB88E14F (utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE avis ADD CONSTRAINT FK_8F91ABF0FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC947A40B286D');
        $this->addSql('DROP INDEX UNIQ_613AC947A40B286D ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location CHANGE id_voiture_id voiture_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC947181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id)');
        $this->addSql('CREATE INDEX IDX_613AC947181A8BA ON offre_de_location (voiture_id)');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_17389453ECB301B6');
        $this->addSql('ALTER TABLE permis ADD photo VARCHAR(255) DEFAULT NULL, CHANGE nom_administrateur_id nom_administrateur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_17389453ECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE voiture ADD kilometrage INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE avis DROP FOREIGN KEY FK_8F91ABF0FB88E14F');
        $this->addSql('DROP TABLE avis');
        $this->addSql('ALTER TABLE voiture DROP kilometrage');
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_17389453ECB301B6');
        $this->addSql('ALTER TABLE permis DROP photo, CHANGE nom_administrateur_id nom_administrateur_id INT NOT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_17389453ECB301B6 FOREIGN KEY (nom_utilisateur_id) REFERENCES utilisateur (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC947181A8BA');
        $this->addSql('DROP INDEX IDX_613AC947181A8BA ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location CHANGE voiture_id id_voiture_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC947A40B286D FOREIGN KEY (id_voiture_id) REFERENCES voiture (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_613AC947A40B286D ON offre_de_location (id_voiture_id)');
    }
}
