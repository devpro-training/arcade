namespace Arcade.Game.Tests;

public class CabinetTests
{
    private readonly MemoryTable _scores = new();
    private readonly Cabinet _cabinet;

    public CabinetTests() => _cabinet = new Cabinet(new OneMaze(), _scores);

    [Fact]
    public async Task A_round_is_played_and_saved()
    {
        var outcome = await _cabinet.PlayAsync("tiny", new Player("ada"), "R");

        Assert.Equal(new Cleared(20), outcome);
        Assert.Equal([new Score("ada", "tiny", 20, "R")], _scores.Items);
    }

    [Fact]
    public async Task An_unknown_maze_saves_nothing()
    {
        Assert.Null(await _cabinet.PlayAsync("moon", new Player("ada"), "R"));
        Assert.Empty(_scores.Items);
    }

    private class OneMaze : IMazeSource
    {
        public Task<IReadOnlyList<Maze>> LoadAsync() =>
            Task.FromResult<IReadOnlyList<Maze>>([Maze.Parse("tiny", ["####", "#S.#", "####"])]);
    }

    private class MemoryTable : IScoreTable
    {
        public List<Score> Items { get; } = [];

        public Task AddAsync(Score score)
        {
            Items.Add(score);
            return Task.CompletedTask;
        }

        public Task<IReadOnlyList<Score>> TopAsync(int count) => Task.FromResult<IReadOnlyList<Score>>(Items);
    }
}
