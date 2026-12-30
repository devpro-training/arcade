<?php

declare(strict_types=1);

use Arcade\Outcome;

use function Arcade\play;

require __DIR__ . '/src/arcade.php';

$maze = (require __DIR__ . '/mazes.php')['first'];

// holds the rounds that the arcade in .NET and in Angular play too
$rounds = [
    'a perfect round clears the maze' => ['DDUURRDDRRUURRD', 180, Outcome::Cleared],
    'a wall stops the player' => ['ULUL', 10, Outcome::Playing],
    'the ghost ends the round' => ['RRDDRRUURRDD', 160, Outcome::Caught],
    'a letter that means nothing changes nothing' => ['r?r', 30, Outcome::Playing],
];

$failures = 0;

foreach ($rounds as $name => [$moves, $score, $outcome]) {
    $round = play($maze, $moves);
    $passed = $round->score === $score && $round->outcome === $outcome;
    $failures += $passed ? 0 : 1;

    echo $passed ? '✓' : '✗', " {$name}: {$round->score} points, {$round->outcome->name}\n";
}

echo count($rounds) - $failures, " passed, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);
