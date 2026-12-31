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
    ) {}

    /** Gives null for a round of the time when the arcade kept no date. */
    public function daysAgo(\DateTimeImmutable $now): ?int
    {
        if ($this->playedAt === null) {
            return null;
        }

        return (int) new \DateTimeImmutable($this->playedAt, new \DateTimeZone('UTC'))->diff($now)->days;
    }
}
