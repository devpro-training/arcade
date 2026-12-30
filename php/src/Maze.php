<?php

declare(strict_types=1);

namespace Arcade;

final readonly class Maze
{
    public Position $start;

    /** @param list<string> $rows */
    public function __construct(public string $name, public array $rows)
    {
        $start = null;

        foreach ($rows as $row => $line) {
            if (strlen($line) !== strlen($rows[0])) {
                throw new InvalidMaze("{$name}, row {$row}: every line needs the same length");
            }

            if (strspn($line, '#.cGS') !== strlen($line)) {
                throw new InvalidMaze("{$name}, row {$row}: there is an unknown tile");
            }

            $column = strpos($line, 'S');

            if ($column !== false) {
                $start = new Position($row, $column);
            }
        }

        $this->start = $start ?? throw new InvalidMaze("{$name}: there is no start, S");
    }
}
