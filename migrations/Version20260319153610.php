<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
<<<<<<<< HEAD:migrations/Version20260319153610.php
final class Version20260319153610 extends AbstractMigration
========
final class Version20260310101522 extends AbstractMigration
>>>>>>>> 44f5b57 (page d'accueil terminer + modifs css):migrations/Version20260310101522.php
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE shopping_list_item CHANGE bought bought TINYINT DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE shopping_list_item CHANGE bought bought TINYINT NOT NULL');
    }
}
