# C# types

The first game of the arcade: a small maze, played in the terminal.

## What the lesson adds

- `Arcade.Game` holds the rules: the maze, the positions, the directions, the player and the three ends of a round.
- `Arcade.Terminal` plays a round from the moves given on the command line.
- `Arcade.Game.Tests` plays three rounds and compares their ends.

The score comes from the moves, and never from the player, so a server can later play a round again and check it.

## Requirements

The SDK of .NET 10.

## Commands

Run the tests:

```bash
dotnet test
```

Play a round, where `U` goes up, `D` down, `L` left and `R` right:

```bash
dotnet run --project Arcade.Terminal RRDDRRUURRDD
```
