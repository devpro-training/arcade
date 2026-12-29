namespace Arcade.Game.Tests;

public class CabinetTests
{
    private readonly MemoryStore _scores = new();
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

    [Fact]
    public async Task Rounds_at_the_same_moment_are_all_saved()
    {
        await Task.WhenAll(Enumerable.Range(1, 30).Select(number =>
            _cabinet.PlayAsync("tiny", new Player($"player {number}"), "R")));

        Assert.Equal(30, _scores.Items.Count);
    }

    private class OneMaze : IMazeSource
    {
        public Task<IReadOnlyList<Maze>> LoadAsync() =>
            Task.FromResult<IReadOnlyList<Maze>>([Maze.Parse("tiny", ["####", "#S.#", "####"])]);
    }

    private class MemoryStore : IStore<Score>
    {
        public List<Score> Items { get; private set; } = [];

        public async Task<List<Score>> LoadAsync()
        {
            await Task.Delay(1);
            return Items;
        }

        public Task SaveAsync(IEnumerable<Score> items)
        {
            Items = [.. items];
            return Task.CompletedTask;
        }
    }
}
