<?php

declare(strict_types=1);

namespace Arcade;

final readonly class Round
{
    /** @param list<string> $tiles */
    public function __construct(
        public array $tiles,
        public Position $player,
        public int $score,
        public int $dotsLeft,
        public Outcome $outcome,
    ) {
    }
}
