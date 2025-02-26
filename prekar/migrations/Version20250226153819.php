<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250226153819 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432181A8BA');
        $this->addSql('DROP INDEX IDX_8933C432181A8BA ON favoris');
        $this->addSql('ALTER TABLE favoris CHANGE voiture_id offre_de_location_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432CFA0EBA1 FOREIGN KEY (offre_de_location_id) REFERENCES offre_de_location (id)');
        $this->addSql('CREATE INDEX IDX_8933C432CFA0EBA1 ON favoris (offre_de_location_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432CFA0EBA1');
        $this->addSql('DROP INDEX IDX_8933C432CFA0EBA1 ON favoris');
        $this->addSql('ALTER TABLE favoris CHANGE offre_de_location_id voiture_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_8933C432181A8BA ON favoris (voiture_id)');
    }
}
