<?php

declare(strict_types=1);

use Arcade\Database;

require __DIR__ . '/vendor/autoload.php';

$files = Database::migrate(require __DIR__ . '/database.php');

echo $files === [] ? "Nothing to change\n" : 'Changed by ' . implode(', ', $files) . "\n";
