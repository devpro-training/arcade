<?php

declare(strict_types=1);

use Arcade\MazeLibrary;

use function Arcade\play;

require __DIR__ . '/vendor/autoload.php';

$mazes = new MazeLibrary(require __DIR__ . '/mazes.php');
$round = play($mazes->find($argv[2] ?? 'first'), $argv[1] ?? '');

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

echo "{$round->outcome->message()}: {$round->score} points, {$round->dotsLeft} dots left\n";
