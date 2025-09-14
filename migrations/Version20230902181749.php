<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230902181749 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE project_languages_to_translate (id INT AUTO_INCREMENT NOT NULL, project_id_id INT NOT NULL, languages_id_id INT NOT NULL, INDEX IDX_A6AAF2466C1197C9 (project_id_id), INDEX IDX_A6AAF246E1721845 (languages_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE project_languages_to_translate ADD CONSTRAINT FK_A6AAF2466C1197C9 FOREIGN KEY (project_id_id) REFERENCES project (id)');
        $this->addSql('ALTER TABLE project_languages_to_translate ADD CONSTRAINT FK_A6AAF246E1721845 FOREIGN KEY (languages_id_id) REFERENCES languages (id)');
        $this->addSql('DROP TABLE project_to_translate_languages');
        $this->addSql('ALTER TABLE languages DROP project_to_translate_languages_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE project_to_translate_languages (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE project_languages_to_translate DROP FOREIGN KEY FK_A6AAF2466C1197C9');
        $this->addSql('ALTER TABLE project_languages_to_translate DROP FOREIGN KEY FK_A6AAF246E1721845');
        $this->addSql('DROP TABLE project_languages_to_translate');
        $this->addSql('ALTER TABLE languages ADD project_to_translate_languages_id INT NOT NULL');
    }
}
