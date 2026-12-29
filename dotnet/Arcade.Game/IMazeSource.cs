namespace Arcade.Game;

public interface IMazeSource
{
    Task<IReadOnlyList<Maze>> LoadAsync();
}
