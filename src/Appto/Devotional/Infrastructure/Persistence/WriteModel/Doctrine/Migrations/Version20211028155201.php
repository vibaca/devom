<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211028155201 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('CREATE EXTENSION IF NOT EXISTS "uuid-ossp"');
        $this->addSql('ALTER TABLE dev_daily_devotional ADD entity_id_uuid UUID');
        $this->addSql('CREATE UNIQUE INDEX dd_uuid_idx ON dev_daily_devotional (entity_id_uuid)');
        $this->addSql("UPDATE dev_daily_devotional 
                            SET entity_id_uuid=uuid_generate_v4()");

        $this->addSql('ALTER TABLE dev_yearly_plan_daily_devotionals ADD daily_devotional_id_uuid UUID');
        $this->addSql("UPDATE dev_yearly_plan_daily_devotionals 
                            SET daily_devotional_id_uuid=(SELECT dd.entity_id_uuid FROM dev_daily_devotional dd WHERE dd.entity_id = daily_devotional_id)");

        $this->addSql('DROP INDEX dd_uuid_idx');

        $this->addSql('DROP SEQUENCE dev_daily_devotional_entity_id_seq CASCADE');
        $this->addSql('ALTER TABLE dev_yearly_plan_daily_devotionals DROP CONSTRAINT IF EXISTS dev_yearly_plan_daily_devotionals_pkey');
        $this->addSql('ALTER TABLE dev_yearly_plan_daily_devotionals DROP COLUMN daily_devotional_id');
        $this->addSql('ALTER TABLE dev_yearly_plan_daily_devotionals RENAME COLUMN daily_devotional_id_uuid TO daily_devotional_id');
        $this->addSql('ALTER TABLE dev_daily_devotional DROP COLUMN entity_id');
        $this->addSql('ALTER TABLE dev_daily_devotional RENAME COLUMN entity_id_uuid TO entity_id');
        $this->addSql('ALTER TABLE dev_daily_devotional ADD PRIMARY KEY (entity_id)');

        $this->addSql('ALTER TABLE dev_yearly_plan_daily_devotionals ADD PRIMARY KEY (plan_id, daily_devotional_id)');
        $this->addSql('CREATE INDEX IDX_66E03F10F47D02A2 ON dev_yearly_plan_daily_devotionals (daily_devotional_id)');
        $this->addSql('ALTER TABLE dev_yearly_plan_daily_devotionals 
            ADD CONSTRAINT FK_66E03F10F47D02A2 FOREIGN KEY (daily_devotional_id) REFERENCES dev_daily_devotional (entity_id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');

    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');
    }
}
