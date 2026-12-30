<?php

declare(strict_types=1);

use Arcade\Database;

return Database::open(getenv('ARCADE_DATABASE') ?: 'sqlite:' . __DIR__ . '/data/arcade.sqlite');
