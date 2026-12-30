<?php

declare(strict_types=1);

use Arcade\Outcome;

use function Arcade\play;

require __DIR__ . '/src/arcade.php';

$mazes = require __DIR__ . '/mazes.php';
$round = play($mazes['first'], $argv[1] ?? '');

$board = $round->tiles;
$board[$round->player->row][$round->player->column] = '@';

// adds a space after each picture, because some terminals give it one column and draw it over two
echo strtr(implode("\n", $board), [
    '#' => '🟦 ',
    '.' => '🔸 ',
    'c' => '🍒 ',
    'G' => '👻 ',
    '@' => '😀 ',
    ' ' => '⬛ ',
]), "\n";

echo match ($round->outcome) {
    Outcome::Playing => "{$round->dotsLeft} dots left",
    Outcome::Cleared => 'The maze is clear',
    Outcome::Caught => 'The ghost wins',
}, ", {$round->score} points\n";
