# Arcade in PHP

The maze in a web page with no JavaScript, or in a terminal.

## Files

- `src/rules.php` holds the rules: `play` takes a maze and all the moves, and gives the state of the round.
- `Direction` and `Outcome` are the enums of the moves and of the ends of a round.
- `Position` is a square of the maze, and `Round` is the state of a round.
- `src/web.php` holds the tools of a page: the session, the token of the forms, and the protection of a text.
- `src/arcade.php` loads these files.
- `public/index.php` receives every request, and only the folder `public` is open to the visitors.
- `templates` holds the pages.
- `mazes.php` returns the mazes, with their names.
- `play.php` is the game of the terminal.
- `tests.php` plays the rounds whose results are the same in [dotnet](../dotnet) and in [angular](../angular).
- `web-tests.php` starts a server on the port 8090, and visits it as a browser does.

## Requirements

PHP 8.5 or a later version, with the extensions `curl` and `mbstring`, which the official image has.

## Commands

Start the web server of PHP on `http://localhost:8080`, for a workstation only:

```bash
php -S 127.0.0.1:8080 -t public
```

Play some moves in the terminal, with the letters `U`, `D`, `L` and `R`:

```bash
php play.php RRDDRR
```

Run the tests:

```bash
php tests.php
php web-tests.php
```
