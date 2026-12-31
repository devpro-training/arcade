<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261231220210 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
        $this->addSql('ALTER TABLE played_round ADD COLUMN trophy_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('CREATE TEMPORARY TABLE __temp__played_round AS SELECT id, maze, points, moves, played_at, player_id FROM played_round');
        $this->addSql('DROP TABLE played_round');
        $this->addSql('CREATE TABLE played_round (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, maze VARCHAR(50) NOT NULL, points INTEGER NOT NULL, moves CLOB NOT NULL, played_at DATETIME NOT NULL, player_id INTEGER NOT NULL, CONSTRAINT FK_7E92388699E6F5DF FOREIGN KEY (player_id) REFERENCES player (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO played_round (id, maze, points, moves, played_at, player_id) SELECT id, maze, points, moves, played_at, player_id FROM __temp__played_round');
        $this->addSql('DROP TABLE __temp__played_round');
        $this->addSql('CREATE INDEX IDX_7E92388627BA8E29 ON played_round (points)');
        $this->addSql('CREATE INDEX IDX_7E92388699E6F5DF ON played_round (player_id)');
    }
}
