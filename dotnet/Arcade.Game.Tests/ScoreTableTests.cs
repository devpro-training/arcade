using Arcade.Data;
using Microsoft.EntityFrameworkCore;

namespace Arcade.Game.Tests;

public sealed class ScoreTableTests : IDisposable
{
    private readonly string _file = Path.GetTempFileName();

    public ScoreTableTests()
    {
        using var db = Open();
        db.Database.Migrate();
    }

    public void Dispose() => File.Delete(_file);

    [Fact]
    public async Task The_table_keeps_the_best_score_of_each_player_in_each_maze()
    {
        await using var db = Open();
        var table = new ScoreTable(db);

        await table.AddAsync(new Score("ada", "first", 30, "RR"));
        await table.AddAsync(new Score("grace", "first", 160, "RRDDRRUURRDD"));
        await table.AddAsync(new Score("ada", "first", 180, "DDUURRDDRRUURRD"));
        await table.AddAsync(new Score("ada", "twins", 70, "RR"));

        Assert.Equal([180, 160, 70], (await table.TopAsync(5)).Select(score => score.Points));
    }

    [Fact]
    public async Task The_first_of_two_equal_scores_stays_ahead()
    {
        await using var db = Open();
        var table = new ScoreTable(db);

        await table.AddAsync(new Score("grace", "first", 30, "RR"));
        await table.AddAsync(new Score("ada", "first", 30, "RR"));

        Assert.Equal(["grace", "ada"], (await table.TopAsync(5)).Select(score => score.Player));
    }

    [Fact]
    public async Task Thirty_first_rounds_of_one_player_are_all_saved()
    {
        // starts each round with Task.Run, because the async methods of SQLite do not give the thread back
        await Task.WhenAll(Enumerable.Range(1, 30).Select(_ => Task.Run(async () =>
        {
            await using var db = Open();
            await new ScoreTable(db).AddAsync(new Score("rosa", "first", 30, "RR"));
        })));

        await using var check = Open();
        Assert.Equal(1, await check.Players.CountAsync());
        Assert.Equal(30, await check.Rounds.CountAsync());
    }

    private ArcadeDb Open() =>
        new(new DbContextOptionsBuilder<ArcadeDb>().UseSqlite($"Data Source={_file};Pooling=False").Options);
}
