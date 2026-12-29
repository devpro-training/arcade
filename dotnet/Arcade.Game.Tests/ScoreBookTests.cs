namespace Arcade.Game.Tests;

public class ScoreBookTests
{
    [Fact]
    public void The_table_keeps_the_best_score_of_each_player_in_each_maze()
    {
        var book = new ScoreBook(
        [
            new Score("ada", "first", 30, "RR"),
            new Score("ada", "first", 180, "DDUURRDDRRUURRD"),
            new Score("grace", "first", 160, "RRDDRRUURRDD")
        ]);

        Assert.Equal([180, 160], book.Top(5).Select(score => score.Points));
    }

    [Fact]
    public async Task The_scores_are_the_same_after_a_save()
    {
        var path = Path.GetTempFileName();

        try
        {
            var store = new JsonStore<Score>(path);
            var score = new Score("ada", "first", 30, "RR");

            await store.SaveAsync([score]);

            Assert.Equal([score], await store.LoadAsync());
        }
        finally
        {
            File.Delete(path);
        }
    }
}
