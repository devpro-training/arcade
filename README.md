# Arcade

A small retro arcade, built lesson after lesson with .NET, Angular, PHP and Symfony.

The arcade has a game, players and a board of high scores.
Each course adds one part to it.

## Applications

The `main` branch has the current code of the arcade, with one folder for each path.

Folder             | Application
-------------------|---------------------------------------------------------------
[dotnet](dotnet)   | The game and its rules, played in a terminal or with a web API
[angular](angular) | The game in the browser
[php](php)         | The game in a web page with no JavaScript, or in a terminal
[symfony](symfony) | The game in a web page again, with the framework Symfony

## Lessons

Each lesson ends with a commit, and a tag marks it.
The name of a tag has the path, the number and the subject of the lesson.

Tag                           | What the lesson adds
------------------------------|--------------------------------------------------------------------------------------------------
`dotnet-01-csharp-types`      | The rules of the maze, in a library
`dotnet-02-csharp-linq-async` | Mazes in files, and a table of scores
`dotnet-03-platform`          | Parts connected by dependency injection, and settings in a file
`dotnet-04-web-api`           | A web API that plays the rounds and keeps the scores
`dotnet-05-ef-core`           | The scores in a database, with Entity Framework Core
`dotnet-06-tests`             | Tests of the API, a maze of the day with its clock, and mutants
`dotnet-07-security`          | Accounts, sessions, and what each player can do
`dotnet-08-realtime`          | A screen that moves by itself, and work in the back
`angular-01-components`       | The maze in the browser, with components and signals
`angular-02-services`         | The mazes and the scores of the API, with services and HTTP
`angular-03-router`           | An address for each maze and each round, with pages that load on demand
`angular-04-forms`            | The sign-in and the new accounts, with a page that is closed to strangers
`angular-05-realtime`         | The table of the scores in real time, with SignalR and RxJS
`angular-06-production`       | The build behind a web server, and tests in a real browser
`php-01-language`             | The rules of the maze in PHP, played in a terminal
`php-02-request`              | The maze in a web page, with a session and forms that another site cannot send
`php-03-objects`              | Three mazes and a table of scores, with objects, an interface and one place for the errors
`php-04-composer`             | Composer loads the classes, and Monolog writes the log behind the interface of PSR-3
`php-05-database`             | The scores and the accounts of the players in SQLite, with migrations and prepared questions
`php-06-tests`                | PHPUnit, PHPStan and PHP CS Fixer behind one command, also in the pipeline
`symfony-01-start`            | The pages again with Symfony: routes, templates in Twig, the profiler and an answer to each error
`symfony-02-services`         | The table of scores behind an interface, with the services of Symfony, a command and a page
`symfony-03-forms`            | A form that keeps the score of a round, with the rules for what a visitor sends
`symfony-04-doctrine`         | The players and their rounds in a database with Doctrine, with migrations and a page for each player
`symfony-05-security`         | An account for each player, a score only for the player who signed in, and a rule on who deletes a round
`symfony-06-production`       | An image for production, logs in JSON with the story of each error, and a worker for the slow work

The code of a tag never changes, so a course always starts from the code that it was tested with.

## Starting a lesson

A lesson starts from one of these two sources:

- **The tag of the lesson before**, downloaded from this repository.
- **The repository of the learner**, when its code passes the tests of that same tag.

The difference between two tags shows what a lesson changed:

```bash
git diff <tag-before> <tag> -- <path>
```

## Contributing

Create an issue, or fork the repository and create a pull request, as [CONTRIBUTING.md](CONTRIBUTING.md) describes.

## License

The code is under the [MIT License](LICENSE), so a learner can copy it, change it and publish the result.
