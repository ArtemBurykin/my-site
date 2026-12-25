<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261225163926 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds portfolio cases and their tags';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE case_item (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, description LONGTEXT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE case_item_case_tag (case_item_id INT NOT NULL, case_tag_id INT NOT NULL, INDEX IDX_AEA182C4BDCCA755 (case_item_id), INDEX IDX_AEA182C4133C24B8 (case_tag_id), PRIMARY KEY (case_item_id, case_tag_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE case_tag (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE case_item_case_tag ADD CONSTRAINT FK_AEA182C4BDCCA755 FOREIGN KEY (case_item_id) REFERENCES case_item (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE case_item_case_tag ADD CONSTRAINT FK_AEA182C4133C24B8 FOREIGN KEY (case_tag_id) REFERENCES case_tag (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE case_item_case_tag DROP FOREIGN KEY FK_AEA182C4BDCCA755');
        $this->addSql('ALTER TABLE case_item_case_tag DROP FOREIGN KEY FK_AEA182C4133C24B8');
        $this->addSql('DROP TABLE case_item');
        $this->addSql('DROP TABLE case_item_case_tag');
        $this->addSql('DROP TABLE case_tag');
    }
}
