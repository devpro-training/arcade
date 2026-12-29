# Arcade

A small retro arcade, built lesson after lesson with .NET, Angular, PHP and Symfony.

The arcade has a game, players and a board of high scores.
Each course adds one part to it, and this repository keeps the finished code of each lesson, so that a learner can start any course without the one before.

## Checkpoints

A checkpoint is the finished code of one lesson.
Each one has its own folder, named after its path, its number and its lesson:

```txt
<path>/<number>-<lesson>/
```

The paths are `dotnet`, `angular`, `php` and `symfony`.
A checkpoint is complete: it builds and passes its tests without any other folder.

Path | Lesson                             | What it adds
-----|------------------------------------|------------------------------------
.NET | [C# types](dotnet/01-csharp-types) | The rules of the maze, in a library

## Starting a lesson

A lesson starts from one of these two sources:

- **The checkpoint of the lesson before**, copied from this repository.
- **The repository of the learner**, when its code passes the tests of that same checkpoint.

## Contributing

Create an issue, or fork the repository and create a pull request, as [CONTRIBUTING.md](CONTRIBUTING.md) describes.

## License

The code is under the [MIT License](LICENSE), so a learner can copy it, change it and publish the result.
