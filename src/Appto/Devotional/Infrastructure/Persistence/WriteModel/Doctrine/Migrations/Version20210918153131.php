<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210918153131 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

/*        $this->addSql('ALTER TABLE dev_yearly_plan ADD topic_id UUID NOT NULL');*/
        $this->addSql('ALTER TABLE dev_yearly_plan ADD topic_id UUID');
        $this->addSql("UPDATE dev_yearly_plan 
                            SET topic_id='2019f630-f0f2-460e-9090-c8850f63be45' 
                            WHERE year_value=2019");
        $this->addSql("UPDATE dev_yearly_plan 
                            SET topic_id='2020f630-f0f2-460e-9090-c8850f63be45' 
                            WHERE year_value=2020");
        $this->addSql("UPDATE dev_yearly_plan 
                            SET topic_id='2021f630-f0f2-460e-9090-c8850f63be45' 
                            WHERE year_value=2021");
        $this->addSql('ALTER TABLE dev_yearly_plan ALTER COLUMN topic_id SET NOT NULL');
        $this->addSql('ALTER TABLE dev_yearly_plan DROP year_value');
        $this->addSql('ALTER TABLE dev_daily_devotional DROP year_value');
    }

    public function down(Schema $schema) : void
    {

    }
}
