<?php

declare(strict_types=1);

namespace Arcade;

final class Database
{
    public static function open(string $address): \PDO
    {
        return \PDO::connect($address, options: [
            // gives each row as an array with the names of the columns
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);
    }

    /** @return list<string> the files that changed the database now */
    public static function migrate(\PDO $database): array
    {
        $database->exec('CREATE TABLE IF NOT EXISTS migrations (file TEXT PRIMARY KEY)');
        $question = $database->prepare('SELECT file FROM migrations');
        $question->execute();
        $files = glob(__DIR__ . '/../migrations/*.sql') ?: throw new \RuntimeException('There is no migration');
        $new = array_values(array_diff(array_map(basename(...), $files), $question->fetchAll(\PDO::FETCH_COLUMN)));

        foreach ($new as $file) {
            $change = file_get_contents(__DIR__ . "/../migrations/{$file}")
                ?: throw new \RuntimeException("The migration {$file} is empty");

            $database->beginTransaction();
            $database->exec($change);
            $database->prepare('INSERT INTO migrations (file) VALUES (?)')->execute([$file]);
            $database->commit();
        }

        return $new;
    }
}
