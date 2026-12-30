<?php

declare(strict_types=1);

namespace Arcade;

final class Players
{
    public function __construct(private readonly \PDO $database)
    {
    }

    /** Opens the account of a player, and creates it the first time. */
    public function enter(Player $player, #[\SensitiveParameter] string $password): void
    {
        $question = $this->database->prepare('SELECT password_hash FROM players WHERE name = ?');
        $question->execute([$player->name]);
        $hash = $question->fetchColumn();

        if ($hash === false) {
            $this->create($player, $password);
        } elseif (!password_verify($password, $hash)) {
            throw new WrongPassword('This name has another password');
        }
    }

    private function create(Player $player, #[\SensitiveParameter] string $password): void
    {
        if (mb_strlen($password) < 8) {
            throw new WeakPassword('A password has 8 characters or more');
        }

        $this->database
            ->prepare('INSERT INTO players (name, password_hash) VALUES (?, ?)')
            ->execute([$player->name, password_hash($password, PASSWORD_DEFAULT)]);
    }
}
