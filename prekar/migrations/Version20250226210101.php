<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250226210101 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE favoris (id INT AUTO_INCREMENT NOT NULL, loueur_id INT DEFAULT NULL, offre_de_location_id INT DEFAULT NULL, INDEX IDX_8933C432DAF8AEE6 (loueur_id), INDEX IDX_8933C432CFA0EBA1 (offre_de_location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432DAF8AEE6 FOREIGN KEY (loueur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432CFA0EBA1 FOREIGN KEY (offre_de_location_id) REFERENCES offre_de_location (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432DAF8AEE6');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432CFA0EBA1');
        $this->addSql('DROP TABLE favoris');
    }
}
