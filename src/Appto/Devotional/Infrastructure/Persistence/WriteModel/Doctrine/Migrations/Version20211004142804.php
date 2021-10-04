<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211004142804 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_devotional ADD created_at_date_time TIMESTAMP(0) WITH TIME ZONE');
        $this->addSql('ALTER TABLE dev_devotional ADD updated_at_date_time TIMESTAMP(0) WITH TIME ZONE');
        $this->addSql('COMMENT ON COLUMN dev_devotional.created_at_date_time IS \'(DC2Type:datetimetz_immutable)\'');
        $this->addSql('COMMENT ON COLUMN dev_devotional.updated_at_date_time IS \'(DC2Type:datetimetz_immutable)\'');
        $this->addSql("UPDATE dev_devotional 
                        SET created_at_date_time= '2000-01-01T00:00:00+00:00', 
                        updated_at_date_time= '2000-01-01T00:00:00+00:00'                    
                    ");
        $this->addSql('ALTER TABLE dev_devotional ALTER COLUMN created_at_date_time SET NOT NULL');
        $this->addSql('ALTER TABLE dev_devotional ALTER COLUMN updated_at_date_time SET NOT NULL');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_devotional DROP created_at_date_time');
        $this->addSql('ALTER TABLE dev_devotional DROP updated_at_date_time');
    }
}
