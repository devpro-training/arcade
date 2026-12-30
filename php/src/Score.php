<?php

declare(strict_types=1);

namespace Arcade;

final readonly class Score
{
    public function __construct(
        public string $player,
        public string $maze,
        public int $points,
        public string $moves,
        public ?string $playedAt = null,
    ) {
    }
}
