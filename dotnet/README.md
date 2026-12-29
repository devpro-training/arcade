# Arcade in .NET

Several mazes, drawn in text files and played in the terminal or with a web API, with a table of the best scores.

## Projects

- `Arcade.Game` holds the rules, the mazes and the scores:
  - `Maze.Parse` reads a maze from its lines, and throws a `MazeException` with the line of a mistake.
  - `MazeLibrary` loads all the files of a folder at the same time, behind the interface `IMazeSource`.
  - `Cabinet` plays a round and saves its score, with any source of mazes and any `IScoreTable`.
- `Arcade.Data` keeps the players and their rounds in a SQLite database, with Entity Framework Core:
  - `ArcadeDb` describes the tables, and `Migrations` holds each change of them.
  - `ScoreTable` saves a round, and gives the best one of each player in each maze.
- `Arcade.Terminal` connects the parts and reads the settings, then plays a round and shows the table.
- `Arcade.Api` offers the mazes and the scores over HTTP, with the same parts.
- `Arcade.Game.Tests` checks the rules, the broken mazes and the scores.

The score comes from the moves, and never from the player, so a server can later play a round again and check it.

## Requirements

The SDK of .NET 10, in any version that `global.json` accepts.

## Commands

Create the database, or bring it to the last version:

```bash
dotnet tool restore
dotnet ef database update --project Arcade.Data --startup-project Arcade.Api
```

Run the tests:

```bash
dotnet test
```

Play a round in the maze `first`, where `U` goes up, `D` down, `L` left and `R` right:

```bash
dotnet run --project Arcade.Terminal first ada RRDDRRUURRDD
```

Show the table of scores:

```bash
dotnet run --project Arcade.Terminal
```

## Web API

Start it on `http://127.0.0.1:5080`:

```bash
dotnet run --project Arcade.Api
```

Request                | Answer
-----------------------|---------------------------------------------------
`GET /mazes`           | All the mazes
`GET /mazes/{name}`    | One maze, or 404
`GET /scores?top=5`    | The best scores, from 1 to 100 lines
`POST /scores`         | Plays a round and saves its score, 201, 400 or 404
`GET /openapi/v1.json` | The description of the API

A round has a player, a maze and moves, and the server calculates the points:

```json
{ "player": "ada", "maze": "first", "moves": "RR" }
```

An error is a JSON object in the format of [RFC 9457](https://www.rfc-editor.org/rfc/rfc9457), with a `title`, a `status` and often a `detail` or `errors`.

## Database

The terminal and the API share the file `arcade.db`.
After a change of `SavedPlayer` or `SavedRound`, add a migration with a name that says the change, format it, and update the database:

```bash
dotnet ef migrations add <name> --project Arcade.Data --startup-project Arcade.Api
dotnet format
dotnet ef database update --project Arcade.Data --startup-project Arcade.Api
```

A test fails when a migration is missing.

## Settings of the terminal

The terminal reads `appsettings.json` in the current folder.
An environment variable replaces a value of the file, and an argument replaces both.

Setting      | Environment variable | Argument              | Meaning
-------------|----------------------|-----------------------|------------------------------
`MazeFolder` | `Arcade__MazeFolder` | `--Arcade:MazeFolder` | The folder of the mazes
`TableSize`  | `Arcade__TableSize`  | `--Arcade:TableSize`  | The number of lines of the table

The database is in `ConnectionStrings:Arcade`, with the environment variable `ConnectionStrings__Arcade`.

An argument comes after `--`:

```bash
dotnet run --project Arcade.Terminal -- --Arcade:TableSize=1
```

## Drawing a maze

A maze is a text file in `mazes`, and all its lines have the same length.

Tile | Meaning
-----|------------------------------------------
`#`  | A wall, also needed all around the maze
`S`  | The start of the player, with a dot
`.`  | A dot, for 10 points
`c`  | A cherry, for 50 points
`G`  | The ghost, which ends the round
