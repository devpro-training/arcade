<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\InvalidMaze;
use Arcade\Maze;
use Arcade\MazeLibrary;
use Arcade\UnknownMaze;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class MazeTest extends TestCase
{
    public function testEveryMazeOfTheArcadeIsRight(): void
    {
        $mazes = new MazeLibrary(require __DIR__ . '/../mazes.php');

        foreach ($mazes->names as $name) {
            self::assertSame($name, $mazes->find($name)->name);
        }
    }

    public function testAnUnknownMazeIsRefused(): void
    {
        $this->expectException(UnknownMaze::class);

        new MazeLibrary([])->find('nothing');
    }

    /** @param list<string> $rows */
    #[TestWith([['###'], 'there is no start'], 'no start')]
    #[TestWith([['#S#', '#'], 'the same length'], 'a short line')]
    #[TestWith([['#S?'], 'an unknown tile'], 'an unknown tile')]
    public function testAWrongMazeIsRefused(array $rows, string $reason): void
    {
        $this->expectException(InvalidMaze::class);
        $this->expectExceptionMessage($reason);

        new Maze('wrong', $rows);
    }
}
