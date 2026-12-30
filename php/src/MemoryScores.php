<?php

declare(strict_types=1);

namespace Arcade;

final class MemoryScores implements ScoreTable
{
    /** @var list<Score> */
    private array $scores = [];

    public function add(Score $score): void
    {
        $this->scores[] = $score;
    }

    public function best(int $count): array
    {
        $scores = $this->scores;
        usort($scores, fn (Score $one, Score $other) => $other->points <=> $one->points);

        return array_slice($scores, 0, $count);
    }
}
