<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261225190000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds a title to portfolio cases';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE case_item ADD title VARCHAR(255) DEFAULT NULL');
        // the existing cases need a title before the column becomes required
        $this->addSql("UPDATE case_item SET title = CONCAT('Case from ', DATE_FORMAT(date, '%d.%m.%Y'))");
        $this->addSql('ALTER TABLE case_item CHANGE title title VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE case_item DROP title');
    }
}
