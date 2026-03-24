<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260323100653 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE item ADD CONSTRAINT FK_1F1B251EC54C8C93 FOREIGN KEY (type_id) REFERENCES item_type (id)');
        $this->addSql('ALTER TABLE item_shop ADD CONSTRAINT FK_645A0859126F525E FOREIGN KEY (item_id) REFERENCES item (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE item_shop ADD CONSTRAINT FK_645A08594D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE shopping_list ADD budget DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE shopping_list_user ADD CONSTRAINT FK_DD39317323245BF9 FOREIGN KEY (shopping_list_id) REFERENCES shopping_list (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE shopping_list_user ADD CONSTRAINT FK_DD393173A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE shopping_list_item ADD CONSTRAINT FK_4FB1C22423245BF9 FOREIGN KEY (shopping_list_id) REFERENCES shopping_list (id)');
        $this->addSql('ALTER TABLE shopping_list_item ADD CONSTRAINT FK_4FB1C224126F525E FOREIGN KEY (item_id) REFERENCES item (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE item DROP FOREIGN KEY FK_1F1B251EC54C8C93');
        $this->addSql('ALTER TABLE item_shop DROP FOREIGN KEY FK_645A0859126F525E');
        $this->addSql('ALTER TABLE item_shop DROP FOREIGN KEY FK_645A08594D16C4DD');
        $this->addSql('ALTER TABLE shopping_list DROP budget');
        $this->addSql('ALTER TABLE shopping_list_item DROP FOREIGN KEY FK_4FB1C22423245BF9');
        $this->addSql('ALTER TABLE shopping_list_item DROP FOREIGN KEY FK_4FB1C224126F525E');
        $this->addSql('ALTER TABLE shopping_list_user DROP FOREIGN KEY FK_DD39317323245BF9');
        $this->addSql('ALTER TABLE shopping_list_user DROP FOREIGN KEY FK_DD393173A76ED395');
    }
}
