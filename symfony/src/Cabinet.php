<?php

declare(strict_types=1);

namespace App;

use Arcade\MazeLibrary;
use Arcade\Round;
use Arcade\Score;
use Arcade\ScoreTable;
use Psr\Clock\ClockInterface;

use function Arcade\play;

final class Cabinet
{
    public function __construct(
        private readonly MazeLibrary $mazes,
        private readonly ScoreTable $scores,
        private readonly ClockInterface $clock,
    ) {}

    public function play(string $player, string $maze, string $moves): Round
    {
        $round = play($this->mazes->find($maze), $moves);
        $this->scores->add(new Score($player, $maze, $round->score, $moves, $this->clock->now()->format('Y-m-d H:i:s')));

        return $round;
    }
}
