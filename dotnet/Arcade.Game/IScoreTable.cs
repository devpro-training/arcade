namespace Arcade.Game;

public interface IScoreTable
{
    Task AddAsync(Score score);

    Task<IReadOnlyList<Score>> TopAsync(int count);
}
