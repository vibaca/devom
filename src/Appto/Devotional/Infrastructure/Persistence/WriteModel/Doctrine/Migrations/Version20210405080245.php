<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210405080245 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_yearly_plan ADD title VARCHAR(255) NULL');
        $this->addSql('ALTER TABLE dev_yearly_plan ADD cover_photo_url_value VARCHAR(255) NULL');
        $this->addSql("UPDATE dev_yearly_plan SET title='', cover_photo_url_value=''");
        $this->addSql('ALTER TABLE dev_yearly_plan ALTER COLUMN title SET NOT NULL, ALTER COLUMN cover_photo_url_value SET NOT NULL ');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_yearly_plan DROP title');
        $this->addSql('ALTER TABLE dev_yearly_plan DROP cover_photo_url_value');
    }
}
