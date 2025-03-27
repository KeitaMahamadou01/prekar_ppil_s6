<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250320094304 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES utilisateur (id)');
        $this->addSql('DROP INDEX IDX_5E9E89CB7A73478A ON location');
        $this->addSql('DROP INDEX IDX_5E9E89CB2B8512BC ON location');
        $this->addSql('ALTER TABLE location ADD juriste_id INT DEFAULT NULL, DROP nom_administrateur_id, DROP nom_juriste_id');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB7B3CC7FD ON location (juriste_id)');
        $this->addSql('DROP INDEX IDX_613AC9472B8512BC ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location ADD administrateur_id INT DEFAULT NULL, DROP nom_administrateur_id');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC9477EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_613AC9477EE5403C ON offre_de_location (administrateur_id)');
        $this->addSql('DROP INDEX IDX_173894532B8512BC ON permis');
        $this->addSql('ALTER TABLE permis CHANGE nom_administrateur_id administrateur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE permis ADD CONSTRAINT FK_173894537EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_173894537EE5403C ON permis (administrateur_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE permis DROP FOREIGN KEY FK_173894537EE5403C');
        $this->addSql('DROP INDEX IDX_173894537EE5403C ON permis');
        $this->addSql('ALTER TABLE permis CHANGE administrateur_id nom_administrateur_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_173894532B8512BC ON permis (nom_administrateur_id)');
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC9477EE5403C');
        $this->addSql('DROP INDEX IDX_613AC9477EE5403C ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location ADD nom_administrateur_id INT NOT NULL, DROP administrateur_id');
        $this->addSql('CREATE INDEX IDX_613AC9472B8512BC ON offre_de_location (nom_administrateur_id)');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB7B3CC7FD');
        $this->addSql('DROP INDEX IDX_5E9E89CB7B3CC7FD ON location');
        $this->addSql('ALTER TABLE location ADD nom_administrateur_id INT NOT NULL, ADD nom_juriste_id INT NOT NULL, DROP juriste_id');
        $this->addSql('CREATE INDEX IDX_5E9E89CB7A73478A ON location (nom_juriste_id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB2B8512BC ON location (nom_administrateur_id)');
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D7B3CC7FD');
    }
}
