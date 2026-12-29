using Arcade.Game;
using Microsoft.Data.Sqlite;
using Microsoft.EntityFrameworkCore;

namespace Arcade.Data;

public class ScoreTable(ArcadeDb db, TimeProvider clock) : IScoreTable
{
    private const int UniqueConstraint = 2067;

    public async Task AddAsync(Score score)
    {
        try
        {
            await SaveAsync(score);
        }
        catch (DbUpdateException problem)
            when (problem.InnerException is SqliteException { SqliteExtendedErrorCode: UniqueConstraint })
        {
            // tries again, because another request created the same player after the search
            db.ChangeTracker.Clear();
            await SaveAsync(score);
        }
    }

    public async Task<IReadOnlyList<Score>> TopAsync(int count) =>
        await db.Rounds
            .Where(round => !round.Player.Rounds.Any(other =>
                other.Maze == round.Maze
                && (other.Points > round.Points || (other.Points == round.Points && other.Id < round.Id))))
            .OrderByDescending(round => round.Points)
            .ThenBy(round => round.Id)
            .Take(count)
            .Select(round => new Score(round.Player.Name, round.Maze, round.Points, round.Moves, round.PlayedAt))
            .ToListAsync();

    private async Task SaveAsync(Score score)
    {
        var player = await db.Players.SingleOrDefaultAsync(player => player.Name == score.Player)
            ?? new SavedPlayer { Name = score.Player };

        db.Rounds.Add(new SavedRound
        {
            Player = player,
            Maze = score.Maze,
            Points = score.Points,
            Moves = score.Moves,
            PlayedAt = clock.GetUtcNow()
        });

        await db.SaveChangesAsync();
    }
}
