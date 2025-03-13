<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313091051 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE litige (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE juriste ADD litige_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE juriste ADD CONSTRAINT FK_C45A4AD1ACCC76A FOREIGN KEY (litige_id) REFERENCES litige (id)');
        $this->addSql('CREATE INDEX IDX_C45A4AD1ACCC76A ON juriste (litige_id)');
        $this->addSql('ALTER TABLE location ADD litige_e_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB47C31C6B FOREIGN KEY (litige_e_id) REFERENCES litige (id)');
        $this->addSql('CREATE INDEX IDX_5E9E89CB47C31C6B ON location (litige_e_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE juriste DROP FOREIGN KEY FK_C45A4AD1ACCC76A');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CB47C31C6B');
        $this->addSql('DROP TABLE litige');
        $this->addSql('DROP INDEX IDX_C45A4AD1ACCC76A ON juriste');
        $this->addSql('ALTER TABLE juriste DROP litige_id');
        $this->addSql('DROP INDEX IDX_5E9E89CB47C31C6B ON location');
        $this->addSql('ALTER TABLE location DROP litige_e_id');
    }
}
