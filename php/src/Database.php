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
        $done = $database->query('SELECT file FROM migrations')->fetchAll(\PDO::FETCH_COLUMN);
        $files = array_map(basename(...), glob(__DIR__ . '/../migrations/*.sql'));
        $new = array_values(array_diff($files, $done));

        foreach ($new as $file) {
            $database->beginTransaction();
            $database->exec(file_get_contents(__DIR__ . "/../migrations/{$file}"));
            $database->prepare('INSERT INTO migrations (file) VALUES (?)')->execute([$file]);
            $database->commit();
        }

        return $new;
    }
}
