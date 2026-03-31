<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260331062757 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE usager_produit (usager_id INT NOT NULL, produit_id INT NOT NULL, PRIMARY KEY (usager_id, produit_id))');
        $this->addSql('CREATE INDEX IDX_A305E12D4F36F0FC ON usager_produit (usager_id)');
        $this->addSql('CREATE INDEX IDX_A305E12DF347EFB ON usager_produit (produit_id)');
        $this->addSql('ALTER TABLE usager_produit ADD CONSTRAINT FK_A305E12D4F36F0FC FOREIGN KEY (usager_id) REFERENCES usager (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE usager_produit ADD CONSTRAINT FK_A305E12DF347EFB FOREIGN KEY (produit_id) REFERENCES produit (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE usager_produit DROP CONSTRAINT FK_A305E12D4F36F0FC');
        $this->addSql('ALTER TABLE usager_produit DROP CONSTRAINT FK_A305E12DF347EFB');
        $this->addSql('DROP TABLE usager_produit');
    }
}
