<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20190921161046 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('CREATE TABLE dev_devotional (id UUID NOT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, author_id UUID NOT NULL, publisher_id UUID NOT NULL, topic_id UUID NOT NULL, passage_reference_version_id UUID NOT NULL, passage_reference_book_name VARCHAR(255) NOT NULL, passage_reference_chapter_number INT NOT NULL, passage_reference_verse_number INT NOT NULL, passage_reference_verse_numbers TEXT NOT NULL, passage_reference_from_verse_number INT NOT NULL, passage_reference_to_verse_number INT NOT NULL, passage_text VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN dev_devotional.passage_reference_verse_numbers IS \'(DC2Type:array)\'');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('DROP TABLE dev_devotional');
    }
}
