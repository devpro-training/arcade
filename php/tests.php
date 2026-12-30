<?php

declare(strict_types=1);

use Arcade\Database;
use Arcade\DatabaseScores;
use Arcade\FileScores;
use Arcade\InvalidMaze;
use Arcade\InvalidName;
use Arcade\Maze;
use Arcade\MazeLibrary;
use Arcade\MemoryScores;
use Arcade\OnePerPlayer;
use Arcade\Outcome;
use Arcade\Player;
use Arcade\Players;
use Arcade\Score;
use Arcade\ScoreTable;
use Arcade\UnknownMaze;
use Arcade\WeakPassword;
use Arcade\WrongPassword;

use function Arcade\play;

require __DIR__ . '/vendor/autoload.php';

$mazes = new MazeLibrary(require __DIR__ . '/mazes.php');
$tests = [];

// holds the rounds that the arcade in .NET and in Angular play too
$rounds = [
    'a perfect round clears the maze' => ['DDUURRDDRRUURRD', 180, Outcome::Cleared],
    'a wall stops the player' => ['ULUL', 10, Outcome::Playing],
    'the ghost ends the round' => ['RRDDRRUURRDD', 160, Outcome::Caught],
    'a letter that means nothing changes nothing' => ['r?r', 30, Outcome::Playing],
];

foreach ($rounds as $name => [$moves, $score, $outcome]) {
    $tests[$name] = function () use ($mazes, $moves, $score, $outcome): bool {
        $round = play($mazes->find('first'), $moves);

        return $round->score === $score && $round->outcome === $outcome;
    };
}

$tests['every maze of the arcade is right'] = fn () => array_map($mazes->find(...), $mazes->names) !== [];
$tests['an unknown maze is refused'] = fn () => refuses(UnknownMaze::class, fn () => $mazes->find('nothing'));
$tests['a maze with no start is refused'] = fn () => refuses(InvalidMaze::class, fn () => new Maze('empty', ['###']));
$tests['a maze with a short line is refused'] = fn () => refuses(InvalidMaze::class, fn () => new Maze('short', ['#S#', '#']));
$tests['a player has a name'] = fn () => refuses(InvalidName::class, fn () => new Player('  '));

$file = tempnam(sys_get_temp_dir(), 'scores');

// gives the same questions to each table, because the arcade cannot see which one it has
$tables = [
    'memory' => fn () => new MemoryScores(),
    'file' => fn () => new FileScores($file),
    'the database' => fn () => new DatabaseScores(emptyDatabase()),
];

foreach ($tables as $name => $create) {
    $tests["the table in {$name} gives the best scores first"] = function () use ($create, $file): bool {
        file_put_contents($file, '');
        $table = $create();
        fill($table);

        return points($table->best(2)) === ['grace 150', 'grace 90'];
    };
    $tests["the table in {$name} can keep one score for each player"] = function () use ($create, $file): bool {
        file_put_contents($file, '');
        $table = new OnePerPlayer($create());
        fill($table);

        return points($table->best(2)) === ['grace 150', 'ada 70'];
    };
}

$tests['a change of the database happens once'] = fn () => Database::migrate(emptyDatabase()) === [];
$tests['the history has the rounds of one player, with their dates'] = function (): bool {
    $table = new DatabaseScores(emptyDatabase());
    fill($table);

    return points($table->roundsOf('grace')) === ['grace 150', 'grace 90'] && $table->roundsOf('ada')[0]->playedAt !== null;
};
$tests['a name with SQL inside finds nothing'] = function (): bool {
    $table = new DatabaseScores(emptyDatabase());
    fill($table);

    return $table->roundsOf("' OR '1' = '1") === [];
};
$tests['an account opens with its own password only'] = function (): bool {
    $players = new Players(emptyDatabase());
    $players->enter(new Player('ada'), 'engine-1843');
    $players->enter(new Player('ada'), 'engine-1843');

    return refuses(WrongPassword::class, fn () => $players->enter(new Player('ada'), 'engine-1844'));
};
$tests['a short password is refused'] = fn () => refuses(
    WeakPassword::class,
    fn () => new Players(emptyDatabase())->enter(new Player('ada'), 'ada'),
);

$failures = 0;

foreach ($tests as $name => $test) {
    try {
        $problem = $test() ? '' : ': wrong answer';
    } catch (Throwable $error) {
        $problem = ": {$error->getMessage()}";
    }

    $failures += $problem === '' ? 0 : 1;

    echo $problem === '' ? '✓' : '✗', " {$name}{$problem}\n";
}

unlink($file);

echo count($tests) - $failures, " passed, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);

/** @param class-string<Throwable> $error */
function refuses(string $error, callable $action): bool
{
    try {
        $action();
    } catch (Throwable $thrown) {
        return $thrown instanceof $error;
    }

    return false;
}

function emptyDatabase(): PDO
{
    $database = Database::open('sqlite::memory:');
    Database::migrate($database);

    return $database;
}

function fill(ScoreTable $table): void
{
    $table->add(new Score('ada', 'first', 70, 'RRDDRR'));
    $table->add(new Score('grace', 'first', 90, 'RRDDRRUU'));
    $table->add(new Score('grace', 'first', 150, 'RRDDRRUURRDD'));
}

/**
 * @param list<Score> $scores
 * @return list<string>
 */
function points(array $scores): array
{
    return array_map(fn (Score $score) => "{$score->player} {$score->points}", $scores);
}
