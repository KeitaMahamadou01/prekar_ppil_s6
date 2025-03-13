<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313094711 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE juriste DROP FOREIGN KEY FK_C45A4AD1ACCC76A');
        $this->addSql('DROP INDEX IDX_C45A4AD1ACCC76A ON juriste');
        $this->addSql('ALTER TABLE juriste DROP litige_id');
        $this->addSql('ALTER TABLE litige ADD juriste_id INT DEFAULT NULL, ADD location_id INT DEFAULT NULL, ADD texte_explicatif LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D7B3CC7FD FOREIGN KEY (juriste_id) REFERENCES juriste (id)');
        $this->addSql('ALTER TABLE litige ADD CONSTRAINT FK_EEE9D46D64D218E FOREIGN KEY (location_id) REFERENCES location (id)');
        $this->addSql('CREATE INDEX IDX_EEE9D46D7B3CC7FD ON litige (juriste_id)');
        $this->addSql('CREATE INDEX IDX_EEE9D46D64D218E ON litige (location_id)');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB47C31C6B');
        $this->addSql('DROP INDEX IDX_5E9E89CB47C31C6B ON location');
        $this->addSql('ALTER TABLE location DROP litige_e_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE juriste ADD litige_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE juriste ADD CONSTRAINT FK_C45A4AD1ACCC76A FOREIGN KEY (litige_id) REFERENCES litige (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_C45A4AD1ACCC76A ON juriste (litige_id)');
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D7B3CC7FD');
        $this->addSql('ALTER TABLE litige DROP FOREIGN KEY FK_EEE9D46D64D218E');
        $this->addSql('DROP INDEX IDX_EEE9D46D7B3CC7FD ON litige');
        $this->addSql('DROP INDEX IDX_EEE9D46D64D218E ON litige');
        $this->addSql('ALTER TABLE litige DROP juriste_id, DROP location_id, DROP texte_explicatif');
        $this->addSql('ALTER TABLE location ADD litige_e_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB47C31C6B FOREIGN KEY (litige_e_id) REFERENCES litige (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_5E9E89CB47C31C6B ON location (litige_e_id)');
    }
}
