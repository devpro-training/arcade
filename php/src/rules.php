<?php

declare(strict_types=1);

namespace Arcade;

const POINTS = ['.' => 10, 'c' => 50];

function play(Maze $maze, string $moves): Round
{
    $tiles = str_replace('S', '.', $maze->rows);
    $player = $maze->start;
    $score = 0;
    $outcome = Outcome::Playing;

    // starts with no direction, because the player eats the first dot before any move
    foreach ([null, ...directions($moves)] as $direction) {
        $next = $direction === null ? $player : $player->next($direction);
        $tile = $tiles[$next->row][$next->column];

        if ($tile === '#') {
            continue;
        }

        $player = $next;

        if ($tile === 'G') {
            $outcome = Outcome::Caught;
            break;
        }

        $score += POINTS[$tile] ?? 0;
        $row = substr_replace($tiles[$player->row], ' ', $player->column, length: 1);
        $tiles = array_values(array_replace($tiles, [$player->row => $row]));

        if (dotsLeft($tiles) === 0) {
            $outcome = Outcome::Cleared;
            break;
        }
    }

    return new Round($tiles, $player, $score, dotsLeft($tiles), $outcome);
}

/** @return list<Direction> */
function directions(string $moves): array
{
    return $moves
        |> strtoupper(...)
        |> str_split(...)
        |> (fn(array $letters) => array_map(Direction::tryFrom(...), $letters))
        |> array_filter(...)
        |> array_values(...);
}

/** @param list<string> $tiles */
function dotsLeft(array $tiles): int
{
    $maze = implode($tiles);

    return substr_count($maze, '.') + substr_count($maze, 'c');
}
