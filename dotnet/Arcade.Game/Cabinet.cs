namespace Arcade.Game;

public class Cabinet(IMazeSource mazes, IScoreTable scores)
{
    public async Task<Outcome?> PlayAsync(string mazeName, Player player, string moves)
    {
        var all = await mazes.LoadAsync();

        if (all.FirstOrDefault(maze => maze.Name == mazeName) is not { } maze)
        {
            return null;
        }

        var outcome = new Round(maze).Play(moves);
        await scores.AddAsync(new Score(player.DisplayName, maze.Name, outcome.Score, moves));

        return outcome;
    }

    public Task<IReadOnlyList<Score>> TopAsync(int count) => scores.TopAsync(count);
}
