# Arcade in PHP

The maze in a web page with no JavaScript, or in a terminal.

## Files

- `src/rules.php` holds the rules: `play` takes a maze and all the moves, and gives the state of the round.
- `Direction` and `Outcome` are the enums of the moves and of the ends of a round.
- `Position` is a square of the maze, and `Round` is the state of a round.
- `Maze` and `Player` refuse a wrong content, and `MazeLibrary` finds a maze by its name.
- `ScoreTable` is the interface of the scores.
  `MemoryScores` and `FileScores` keep them, and `OnePerPlayer` shows the best one of each player.
- `Pages` answers the requests, with the library and the table that it receives.
- `VisitorMistake` marks the errors whose message is for the visitor.
- `src/web.php` holds the tools of a page: the session, the token of the forms, and the protection of a text.
- `composer.json` says how to load these files and which libraries the arcade needs, and `composer.lock` holds their exact versions.
- `public/index.php` receives every request, creates the objects, and catches the errors.
  Only the folder `public` is open to the visitors.
- `data` holds the scores, in the file `scores.jsonl`, or in the one of the variable `ARCADE_SCORES`.
- The log goes to the console, or to the file of the variable `ARCADE_LOG`.
- `templates` holds the pages.
- `mazes.php` returns the mazes, with their names.
- `play.php` is the game of the terminal.
- `tests.php` checks the objects, and plays the rounds whose results are the same in [dotnet](../dotnet) and in [angular](../angular).
- `web-tests.php` starts a server on the port 8090, and visits it as a browser does.

## Requirements

PHP 8.5 or a later version, with the extensions `curl` and `mbstring`, which the official image has.
[Composer](https://getcomposer.org) 2 installs the libraries.

## Commands

Install the libraries:

```bash
composer install
```

Start the web server of PHP on `http://localhost:8080`, for a workstation only:

```bash
php -S 127.0.0.1:8080 -t public
```

Play some moves in the terminal, with the letters `U`, `D`, `L` and `R`:

```bash
php play.php RRDDRR
php play.php DDRRRR tunnel
```

Run the tests:

```bash
php tests.php
php web-tests.php
```
