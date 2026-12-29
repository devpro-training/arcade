# Arcade in .NET

Several mazes, drawn in text files and played in the terminal, with a table of the best scores.

## Projects

- `Arcade.Game` holds the rules, the mazes and the scores:
  - `Maze.Parse` reads a maze from its lines, and throws a `MazeException` with the line of a mistake.
  - `MazeLibrary` loads all the files of a folder at the same time, behind the interface `IMazeSource`.
  - `JsonStore<T>` reads and writes a list of any type in a JSON file, behind the interface `IStore<T>`.
  - `ScoreBook` keeps the scores, and gives the best one of each player in each maze.
  - `Cabinet` plays a round and saves its score, with any source of mazes and any store.
- `Arcade.Terminal` connects the parts and reads the settings, then plays a round and shows the table.
- `Arcade.Game.Tests` checks the rules, the broken mazes and the scores.

The score comes from the moves, and never from the player, so a server can later play a round again and check it.

## Requirements

The SDK of .NET 10, in any version that `global.json` accepts.

## Commands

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

## Settings

The program reads `appsettings.json` in the current folder.
An environment variable replaces a value of the file, and an argument replaces both.

Setting      | Environment variable | Argument              | Meaning
-------------|----------------------|-----------------------|------------------------------
`MazeFolder` | `Arcade__MazeFolder` | `--Arcade:MazeFolder` | The folder of the mazes
`ScoreFile`  | `Arcade__ScoreFile`  | `--Arcade:ScoreFile`  | The file of the scores
`TableSize`  | `Arcade__TableSize`  | `--Arcade:TableSize`  | The number of lines of the table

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
