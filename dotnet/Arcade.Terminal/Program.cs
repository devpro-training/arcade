using Arcade.Game;

try
{
    var mazes = await MazeLibrary.LoadAsync("mazes");
    var store = new JsonStore<Score>("scores.json");
    var book = new ScoreBook(await store.LoadAsync());

    if (args is [var mazeName, var playerName, var moves])
    {
        if (mazes.FirstOrDefault(maze => maze.Name == mazeName) is not { } maze)
        {
            Console.WriteLine($"No maze {mazeName}: choose {string.Join(", ", mazes.Select(maze => maze.Name))}");
            return 1;
        }

        var player = new Player(playerName);
        var outcome = new Round(maze).Play(moves);

        Console.WriteLine($"{player.DisplayName} {Describe(outcome)}: {outcome.Score} points");

        book.Add(new Score(player.DisplayName, maze.Name, outcome.Score, moves));
        await store.SaveAsync(book.All);
    }

    foreach (var (rank, score) in book.Top(5).Index())
    {
        Console.WriteLine($"{rank + 1}. {score.Player,-10} {score.Maze,-10} {score.Points,5}");
    }

    return 0;
}
catch (MazeException problem)
{
    Console.WriteLine(problem.Message);
    return 1;
}

static string Describe(Outcome outcome) => outcome switch
{
    Cleared => "clears the maze",
    Caught { Where: var where } => $"meets the ghost at row {where.Row}, column {where.Column}",
    Stopped { DotsLeft: 1 } => "leaves one dot behind",
    Stopped { DotsLeft: var dots } => $"leaves {dots} dots behind",
    _ => throw new InvalidOperationException($"Unknown outcome: {outcome}")
};
