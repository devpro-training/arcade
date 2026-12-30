<?php

declare(strict_types=1);

namespace Arcade;

final readonly class Position
{
    public function __construct(
        public int $row,
        public int $column,
    ) {
    }

    public function next(Direction $direction): self
    {
        return match ($direction) {
            Direction::Up => clone($this, ['row' => $this->row - 1]),
            Direction::Down => clone($this, ['row' => $this->row + 1]),
            Direction::Left => clone($this, ['column' => $this->column - 1]),
            Direction::Right => clone($this, ['column' => $this->column + 1]),
        };
    }
}
