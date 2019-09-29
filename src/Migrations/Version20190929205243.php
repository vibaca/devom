<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20190929205243 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('CREATE TABLE dev_devotional (id UUID NOT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, author_id UUID NOT NULL, publisher_id UUID NOT NULL, passage_reference_verse_numbers JSON DEFAULT NULL, passage_reference_version_id VARCHAR(255) DEFAULT NULL, passage_reference_book_name VARCHAR(255) DEFAULT NULL, passage_reference_chapter_number INT DEFAULT NULL, passage_reference_verse_number INT DEFAULT NULL, passage_reference_from_verse_number INT DEFAULT NULL, passage_reference_to_verse_number INT DEFAULT NULL, passage_text VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE dev_devotional_topics (devotional_id UUID NOT NULL, topic_id UUID NOT NULL, PRIMARY KEY(devotional_id, topic_id))');
        $this->addSql('CREATE INDEX IDX_F442F69E26FD5B14 ON dev_devotional_topics (devotional_id)');
        $this->addSql('CREATE INDEX IDX_F442F69E1F55203D ON dev_devotional_topics (topic_id)');
        $this->addSql('CREATE TABLE dev_topic (id UUID NOT NULL, title VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE dev_devotional_topics ADD CONSTRAINT FK_F442F69E26FD5B14 FOREIGN KEY (devotional_id) REFERENCES dev_devotional (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE dev_devotional_topics ADD CONSTRAINT FK_F442F69E1F55203D FOREIGN KEY (topic_id) REFERENCES dev_topic (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_devotional_topics DROP CONSTRAINT FK_F442F69E26FD5B14');
        $this->addSql('ALTER TABLE dev_devotional_topics DROP CONSTRAINT FK_F442F69E1F55203D');
        $this->addSql('DROP TABLE dev_devotional');
        $this->addSql('DROP TABLE dev_devotional_topics');
        $this->addSql('DROP TABLE dev_topic');
    }
}
