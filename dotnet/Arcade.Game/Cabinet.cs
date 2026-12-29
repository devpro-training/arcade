namespace Arcade.Game;

public class Cabinet(IMazeSource mazes, IStore<Score> scores)
{
    private readonly SemaphoreSlim _door = new(1);

    public async Task<Outcome?> PlayAsync(string mazeName, Player player, string moves)
    {
        var all = await mazes.LoadAsync();

        if (all.FirstOrDefault(maze => maze.Name == mazeName) is not { } maze)
        {
            return null;
        }

        var outcome = new Round(maze).Play(moves);
        await SaveAsync(new Score(player.DisplayName, maze.Name, outcome.Score, moves));

        return outcome;
    }

    public async Task<IReadOnlyList<Score>> TopAsync(int count)
    {
        await _door.WaitAsync();

        try
        {
            return new ScoreBook(await scores.LoadAsync()).Top(count);
        }
        finally
        {
            _door.Release();
        }
    }

    private async Task SaveAsync(Score score)
    {
        await _door.WaitAsync();

        try
        {
            var book = new ScoreBook(await scores.LoadAsync());
            book.Add(score);
            await scores.SaveAsync(book.All);
        }
        finally
        {
            _door.Release();
        }
    }
}
