<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\Database;
use Arcade\DatabaseScores;
use Arcade\Player;
use Arcade\Players;
use Arcade\Score;
use Arcade\WeakPassword;
use Arcade\WrongPassword;
use PHPUnit\Framework\TestCase;

final class DatabaseTest extends TestCase
{
    private \PDO $database;

    protected function setUp(): void
    {
        $this->database = Database::open('sqlite::memory:');
        Database::migrate($this->database);
    }

    public function testAChangeOfTheDatabaseHappensOnce(): void
    {
        self::assertSame([], Database::migrate($this->database));
    }

    public function testTheHistoryHasTheRoundsOfOnePlayer(): void
    {
        $scores = new DatabaseScores($this->database);
        $scores->add(new Score('ada', 'twins', 20, 'DD'));
        $scores->add(new Score('grace', 'tunnel', 70, 'DDRRRRD'));

        $rounds = $scores->roundsOf('ada');

        self::assertCount(1, $rounds);
        self::assertSame(20, $rounds[0]->points);
        self::assertNotNull($rounds[0]->playedAt);
    }

    public function testANameWithSqlInsideFindsNothing(): void
    {
        $scores = new DatabaseScores($this->database);
        $scores->add(new Score('ada', 'twins', 20, 'DD'));

        self::assertSame([], $scores->roundsOf("' OR '1' = '1"));
    }

    public function testAnAccountOpensWithItsOwnPasswordOnly(): void
    {
        $players = new Players($this->database);
        $players->enter(new Player('ada'), 'engine-1843');
        $players->enter(new Player('ada'), 'engine-1843');

        $this->expectException(WrongPassword::class);

        $players->enter(new Player('ada'), 'engine-1844');
    }

    public function testAShortPasswordIsRefused(): void
    {
        $this->expectException(WeakPassword::class);

        new Players($this->database)->enter(new Player('ada'), 'ada');
    }
}
