using Microsoft.Extensions.Time.Testing;

namespace Arcade.Game.Tests;

public class DailyMazeTests
{
    private readonly FakeTimeProvider _clock = new(new DateTimeOffset(2026, 12, 29, 23, 59, 59, TimeSpan.Zero));

    [Fact]
    public async Task The_maze_changes_at_midnight()
    {
        var daily = new DailyMaze(new Mazes("north", "south"), _clock);

        var before = await daily.PickAsync();
        _clock.Advance(TimeSpan.FromSeconds(1));
        var after = await daily.PickAsync();

        Assert.NotEqual(before!.Name, after!.Name);
    }

    [Fact]
    public async Task Every_maze_has_its_day()
    {
        var daily = new DailyMaze(new Mazes("north", "south", "east"), _clock);
        var names = new List<string>();

        for (var day = 0; day < 3; day++)
        {
            names.Add((await daily.PickAsync())!.Name);
            _clock.Advance(TimeSpan.FromDays(1));
        }

        Assert.Equal(["east", "north", "south"], names.Order());
    }

    [Fact]
    public async Task No_maze_gives_no_answer()
    {
        Assert.Null(await new DailyMaze(new Mazes(), _clock).PickAsync());
    }

    private class Mazes(params string[] names) : IMazeSource
    {
        public Task<IReadOnlyList<Maze>> LoadAsync() =>
            Task.FromResult<IReadOnlyList<Maze>>([.. names.Select(name => Maze.Parse(name, ["####", "#S.#", "####"]))]);
    }
}
