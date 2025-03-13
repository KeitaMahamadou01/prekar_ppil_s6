<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250312223553 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC947A40B286D');
        $this->addSql('DROP INDEX UNIQ_613AC947A40B286D ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location CHANGE id_voiture_id voiture_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC947181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id)');
        $this->addSql('CREATE INDEX IDX_613AC947181A8BA ON offre_de_location (voiture_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_de_location DROP FOREIGN KEY FK_613AC947181A8BA');
        $this->addSql('DROP INDEX IDX_613AC947181A8BA ON offre_de_location');
        $this->addSql('ALTER TABLE offre_de_location CHANGE voiture_id id_voiture_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_de_location ADD CONSTRAINT FK_613AC947A40B286D FOREIGN KEY (id_voiture_id) REFERENCES voiture (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_613AC947A40B286D ON offre_de_location (id_voiture_id)');
    }
}
