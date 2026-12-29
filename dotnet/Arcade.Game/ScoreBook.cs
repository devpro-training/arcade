namespace Arcade.Game;

public class ScoreBook(IEnumerable<Score> scores)
{
    private readonly List<Score> _scores = [.. scores];

    public IReadOnlyList<Score> All => _scores;

    public void Add(Score score) => _scores.Add(score);

    public IReadOnlyList<Score> Top(int count) =>
    [
        .. _scores
            .GroupBy(score => (score.Player, score.Maze))
            .Select(group => group.MaxBy(score => score.Points)!)
            .OrderByDescending(score => score.Points)
            .ThenBy(score => score.Player)
            .Take(count)
    ];
}
