<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260526134134 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE registration ADD summit_id INT NOT NULL');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A77CE37B3E FOREIGN KEY (summit_id) REFERENCES summit (id)');
        $this->addSql('CREATE INDEX IDX_62A8A7A77CE37B3E ON registration (summit_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A77CE37B3E');
        $this->addSql('DROP INDEX IDX_62A8A7A77CE37B3E ON registration');
        $this->addSql('ALTER TABLE registration DROP summit_id');
    }
}
