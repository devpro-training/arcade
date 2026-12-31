<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\MazeLibrary;
use Arcade\Outcome;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

use function Arcade\play;

final class RulesTest extends TestCase
{
    // holds the rounds that the arcade in .NET and in Angular play too
    #[TestWith(['DDUURRDDRRUURRD', 180, Outcome::Cleared], 'a perfect round clears the maze')]
    #[TestWith(['ULUL', 10, Outcome::Playing], 'a wall stops the player')]
    #[TestWith(['RRDDRRUURRDD', 160, Outcome::Caught], 'the ghost ends the round')]
    #[TestWith(['r?r', 30, Outcome::Playing], 'a letter that means nothing changes nothing')]
    public function testMovesGiveAScore(string $moves, int $score, Outcome $outcome): void
    {
        $mazes = new MazeLibrary(require __DIR__ . '/../mazes.php');

        $round = play($mazes->find('first'), $moves);

        self::assertSame($score, $round->score);
        self::assertSame($outcome, $round->outcome);
    }
}
