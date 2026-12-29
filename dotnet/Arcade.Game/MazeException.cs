namespace Arcade.Game;

public class MazeException(string maze, int line, string problem)
    : Exception($"Maze {maze}, line {line}: {problem}")
{
    public int Line { get; } = line;
}
