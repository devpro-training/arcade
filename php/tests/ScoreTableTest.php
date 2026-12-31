<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\Database;
use Arcade\DatabaseScores;
use Arcade\FileScores;
use Arcade\MemoryScores;
use Arcade\OnePerPlayer;
use Arcade\Score;
use Arcade\ScoreTable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ScoreTableTest extends TestCase
{
    /** @return iterable<string, array{ScoreTable}> */
    public static function tables(): iterable
    {
        $database = Database::open('sqlite::memory:');
        Database::migrate($database);

        yield 'in memory' => [new MemoryScores()];
        yield 'in a file' => [new FileScores(sys_get_temp_dir() . '/' . uniqid('scores'))];
        yield 'in a database' => [new DatabaseScores($database)];
    }

    #[DataProvider('tables')]
    public function testATableGivesTheBestScoresFirst(ScoreTable $table): void
    {
        self::assertSame([], $table->best(2));

        $table->add(new Score('ada', 'first', 70, 'RRDDRR'));
        $table->add(new Score('grace', 'first', 90, 'RRDDRRUU'));
        $table->add(new Score('grace', 'first', 150, 'RRDDRRUURRDD'));

        self::assertSame(['grace 150', 'grace 90'], self::points($table->best(2)));
        self::assertSame(['grace 150', 'ada 70'], self::points(new OnePerPlayer($table)->best(2)));
    }

    /**
     * @param list<Score> $scores
     * @return list<string>
     */
    private static function points(array $scores): array
    {
        return array_map(fn(Score $score) => "{$score->player} {$score->points}", $scores);
    }
}
