# Arcade in .NET

Several mazes, drawn in text files and played in the terminal, with a table of the best scores.

## Projects

- `Arcade.Game` holds the rules, the mazes and the scores:
  - `Maze.Parse` reads a maze from its lines, and throws a `MazeException` with the line of a mistake.
  - `MazeLibrary` loads all the files of a folder at the same time.
  - `JsonStore<T>` reads and writes a list of any type in a JSON file.
  - `ScoreBook` keeps the scores, and gives the best one of each player in each maze.
- `Arcade.Terminal` takes the name of a maze, the player and the moves, then shows the table.
- `Arcade.Game.Tests` checks the rules, the broken mazes and the scores.

The score comes from the moves, and never from the player, so a server can later play a round again and check it.

## Requirements

The SDK of .NET 10.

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

The program reads the folder `mazes` and writes `scores.json` in the current folder.

## Drawing a maze

A maze is a text file in `mazes`, and all its lines have the same length.

Tile | Meaning
-----|------------------------------------------
`#`  | A wall, also needed all around the maze
`S`  | The start of the player, with a dot
`.`  | A dot, for 10 points
`c`  | A cherry, for 50 points
`G`  | The ghost, which ends the round
