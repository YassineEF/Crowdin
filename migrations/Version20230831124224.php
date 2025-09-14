<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230831124224 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE source_traduit ADD user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE source_traduit ADD CONSTRAINT FK_2B05CE3DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_2B05CE3DA76ED395 ON source_traduit (user_id)');
        $this->addSql('ALTER TABLE user ADD is_verified TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP is_verified');
        $this->addSql('ALTER TABLE source_traduit DROP FOREIGN KEY FK_2B05CE3DA76ED395');
        $this->addSql('DROP INDEX IDX_2B05CE3DA76ED395 ON source_traduit');
        $this->addSql('ALTER TABLE source_traduit DROP user_id');
    }
}
