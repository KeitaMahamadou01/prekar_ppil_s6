<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250316113550 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE litige (id INT AUTO_INCREMENT NOT NULL, texte_explicatif LONGTEXT DEFAULT NULL, juriste_id INT DEFAULT NULL, location_id INT DEFAULT NULL, INDEX IDX_EEE9D46D7B3CC7FD (juriste_id), INDEX IDX_EEE9D46D64D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D64D218E FOREIGN KEY (location_id) REFERENCES location (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D7B3CC7FD');
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D64D218E');
        $this->addSql('DROP TABLE litige');
    }
}
