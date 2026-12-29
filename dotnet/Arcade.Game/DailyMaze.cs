namespace Arcade.Game;

public class DailyMaze(IMazeSource mazes, TimeProvider clock)
{
    public async Task<Maze?> PickAsync()
    {
        var all = await mazes.LoadAsync();

        if (all.Count == 0)
        {
            return null;
        }

        var today = DateOnly.FromDateTime(clock.GetUtcNow().UtcDateTime);
        return all[today.DayNumber % all.Count];
    }
}
