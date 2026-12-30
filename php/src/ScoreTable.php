<?php

declare(strict_types=1);

namespace Arcade;

interface ScoreTable
{
    public function add(Score $score): void;

    /** @return list<Score> the best ones first */
    public function best(int $count): array;
}
