<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261225180000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds a slug to portfolio cases';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE case_item ADD slug VARCHAR(255) DEFAULT NULL');
        // the existing cases need unique slugs before the index is created
        $this->addSql("UPDATE case_item SET slug = CONCAT('case-', id)");
        $this->addSql('ALTER TABLE case_item CHANGE slug slug VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9E03FFAD989D9B62 ON case_item (slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_9E03FFAD989D9B62 ON case_item');
        $this->addSql('ALTER TABLE case_item DROP slug');
    }
}
