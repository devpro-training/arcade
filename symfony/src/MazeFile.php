<?php

declare(strict_types=1);

namespace App;

use Arcade\MazeLibrary;

final class MazeFile
{
    public static function open(string $file): MazeLibrary
    {
        return new MazeLibrary(require $file);
    }
}
