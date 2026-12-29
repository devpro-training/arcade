namespace Arcade.Terminal;

public class ArcadeOptions
{
    public string MazeFolder { get; set; } = "mazes";

    public string ScoreFile { get; set; } = "scores.json";

    public int TableSize { get; set; } = 5;
}
