# Arcade in Symfony

This is the arcade written again with Symfony 8.2 and PHP 8.5.
The address of a page holds the moves of the round, so a round is a link.

## Content

- `game` holds the rules of the maze, copied from [php](../php), and no file of it names Symfony.
- `src/Cabinet.php` plays a round and keeps its score, for each entrance that needs it.
- `src/Entity` holds the player and the round, `src/Repository` asks the database for them, and `src/Migrations` holds each change of its structure.
- `src/Form` holds the form that sends a round and the rules of its fields, and `src/Validator` holds the rule of a finished round.
- `src/Security` says who can delete a round, and `config/packages/security.yaml` says how a player signs in.
- `src/Message` says what to do later, and `src/MessageHandler` does it in a worker.
- `src/Controller` answers the requests, `src/Command` answers the terminal, and `templates` holds the pages in Twig.
- `config` holds the settings: `services.yaml` chooses the table of scores, and `packages/exceptions.yaml` gives the code 404 to an unknown maze.
- `Dockerfile`, `compose.yaml` and `docker` hold what a server needs.
- `tests` asks for the pages as a browser does, with no server.

## Commands

Install the libraries:

```bash
composer install
```

Create the database, or bring it to the last structure:

```bash
php bin/console doctrine:migrations:migrate
```

Start the arcade, then open <http://localhost:8080>:

```bash
php -S localhost:8080 -t public
```

Play a round in the terminal, and keep its score:

```bash
php bin/console arcade:play first RRDD --player ada
```

Run all the checks, as the pipeline does:

```bash
composer check
```

## Production

Write the secret of the server, in a file that Git ignores:

```bash
echo "APP_SECRET=$(openssl rand -hex 32)" > .env.prod.local
```

Build the image, create the database, then start the arcade and its worker on the port 8080:

```bash
docker compose build
docker compose run --rm web php bin/console doctrine:migrations:migrate --no-interaction
docker compose up --detach --wait
```

## Settings

The variable `DATABASE_URL` gives the address of the database, and its usual value in `.env` is a file of SQLite in `var`, one for each environment.
`MESSENGER_TRANSPORT_DSN` says where the messages wait, and its usual value is the same database.

## Secrets

The files `.env`, `.env.dev` and `.env.test` are in Git, and they hold no secret.
A real server gives its own `APP_SECRET`, as [Production](#production) shows.
