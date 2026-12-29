namespace Arcade.Game;

public class Cabinet(IMazeSource mazes, IStore<Score> scores)
{
    public async Task<Outcome?> PlayAsync(string mazeName, Player player, string moves)
    {
        var all = await mazes.LoadAsync();

        if (all.FirstOrDefault(maze => maze.Name == mazeName) is not { } maze)
        {
            return null;
        }

        var outcome = new Round(maze).Play(moves);

        var book = new ScoreBook(await scores.LoadAsync());
        book.Add(new Score(player.DisplayName, maze.Name, outcome.Score, moves));
        await scores.SaveAsync(book.All);

        return outcome;
    }

    public async Task<IReadOnlyList<Score>> TopAsync(int count) =>
        new ScoreBook(await scores.LoadAsync()).Top(count);
}
