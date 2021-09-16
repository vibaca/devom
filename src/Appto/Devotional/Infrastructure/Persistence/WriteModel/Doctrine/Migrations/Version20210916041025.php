<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210916041025 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_yearly_plan ADD description TEXT');
        $this->addSql('ALTER TABLE dev_yearly_plan ADD author_id UUID');
        $this->addSql('ALTER TABLE dev_yearly_plan ADD publisher_id UUID');
        $this->addSql("UPDATE dev_yearly_plan 
                        SET description='', 
                        author_id='eeef78ed-043e-40db-9eae-8a0d77950ceb', 
                        publisher_id='e5f12936-1339-4dbc-b339-fb0ba42b13a9'
                    ");
        $this->addSql('ALTER TABLE dev_yearly_plan ALTER COLUMN description SET NOT NULL');
        $this->addSql('ALTER TABLE dev_yearly_plan ALTER COLUMN author_id SET NOT NULL');
        $this->addSql('ALTER TABLE dev_yearly_plan ALTER COLUMN publisher_id SET NOT NULL');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->abortIf($this->connection->getDatabasePlatform()->getName() !== 'postgresql', 'Migration can only be executed safely on \'postgresql\'.');

        $this->addSql('ALTER TABLE dev_yearly_plan DROP description');
        $this->addSql('ALTER TABLE dev_yearly_plan DROP author_id');
        $this->addSql('ALTER TABLE dev_yearly_plan DROP publisher_id');
    }
}
