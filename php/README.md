# Arcade in PHP

The rules of the maze, played in a terminal.

## Files

- `src/rules.php` holds the rules: `play` takes a maze and all the moves, and gives the state of the round.
- `Direction` and `Outcome` are the enums of the moves and of the ends of a round.
- `Position` is a square of the maze, and `Round` is the state of a round.
- `src/arcade.php` loads these files.
- `mazes.php` returns the mazes, with their names.
- `play.php` is the game of the terminal.
- `tests.php` plays the rounds whose results are the same in [dotnet](../dotnet) and in [angular](../angular).

## Requirements

PHP 8.5 or a later version, with no extension to add.

## Commands

Play some moves, with the letters `U`, `D`, `L` and `R`:

```bash
php play.php RRDDRR
```

Run the tests:

```bash
php tests.php
```
