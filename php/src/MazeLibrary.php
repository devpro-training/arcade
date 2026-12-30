<?php

declare(strict_types=1);

namespace Arcade;

final class MazeLibrary
{
    /** @param array<string, list<string>> $mazes */
    public function __construct(private readonly array $mazes)
    {
    }

    /** @var list<string> */
    public array $names {
        get => array_keys($this->mazes);
    }

    public function find(string $name): Maze
    {
        return new Maze($name, $this->mazes[$name] ?? throw new UnknownMaze("There is no maze {$name}"));
    }
}
