<?php

declare(strict_types=1);

namespace Arcade;

final class OnePerPlayer implements ScoreTable
{
    public function __construct(private readonly ScoreTable $scores)
    {
    }

    public function add(Score $score): void
    {
        $this->scores->add($score);
    }

    public function best(int $count): array
    {
        $best = [];

        foreach ($this->scores->best(PHP_INT_MAX) as $score) {
            $best[$score->player] ??= $score;
        }

        return array_slice(array_values($best), 0, $count);
    }
}
