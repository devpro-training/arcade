# Arcade in PHP

The maze in a web page with no JavaScript, or in a terminal.

## Files

- `src/rules.php` holds the rules: `play` takes a maze and all the moves, and gives the state of the round.
- `Direction` and `Outcome` are the enums of the moves and of the ends of a round.
- `Position` is a square of the maze, and `Round` is the state of a round.
- `Maze` and `Player` refuse a wrong content, and `MazeLibrary` finds a maze by its name.
- `ScoreTable` is the interface of the scores.
  `MemoryScores`, `FileScores` and `DatabaseScores` keep them, and `OnePerPlayer` shows the best one of each player.
- `Pages` answers the requests, with the library and the table that it receives.
- `Players` opens and creates the accounts, and keeps only the hash of a password.
- `Database` opens the database and runs the files of `migrations`, each one once.
- `VisitorMistake` marks the errors whose message is for the visitor.
- `src/web.php` holds the tools of a page: the session, the token of the forms, and the protection of a text.
- `composer.json` says how to load these files and which libraries the arcade needs, and `composer.lock` holds their exact versions.
- `public/index.php` receives every request, creates the objects, and catches the errors.
  Only the folder `public` is open to the visitors.
- `database.php` opens `data/arcade.sqlite`, or the address of the variable `ARCADE_DATABASE`, such as `sqlite:/tmp/arcade.sqlite`.
- The log goes to the console, or to the file of the variable `ARCADE_LOG`.
- `templates` holds the pages.
- `mazes.php` returns the mazes, with their names.
- `play.php` is the game of the terminal.
- `tests` holds the tests of PHPUnit.
  `RulesTest` plays the rounds whose results are the same in [dotnet](../dotnet) and in [angular](../angular), and `WebTest` starts a server on the port 8090.
- `phpunit.xml`, `phpstan.neon` and `.php-cs-fixer.dist.php` configure the checks.

## Requirements

PHP 8.5 or a later version, with the extensions `curl`, `mbstring` and `pdo_sqlite`, which the official image has.
[Composer](https://getcomposer.org) 2 installs the libraries.

## Commands

Install the libraries:

```bash
composer install
```

Create the database, or change its structure after an update:

```bash
php migrate.php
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

Run all the checks, as the pipeline does:

```bash
composer check
```

Run the tests of the objects only, or repair the style:

```bash
vendor/bin/phpunit --testsuite unit
composer fix
```
