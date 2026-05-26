<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260526144119 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE registration CHANGE email email VARCHAR(180) NOT NULL, CHANGE firstname first_name VARCHAR(100) NOT NULL, CHANGE mealpreference meal_preference VARCHAR(50) NOT NULL, CHANGE privacy_concent privacy_consent TINYINT NOT NULL, CHANGE createdat created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE registration CHANGE email email VARCHAR(200) NOT NULL, CHANGE first_name firstname VARCHAR(100) NOT NULL, CHANGE meal_preference mealpreference VARCHAR(50) NOT NULL, CHANGE privacy_consent privacy_concent TINYINT NOT NULL, CHANGE created_at createdat DATETIME NOT NULL');
    }
}
