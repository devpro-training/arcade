namespace Arcade.Game.Tests;

public class MazeTests
{
    [Theory]
    [InlineData("####", "#S#", 2)]
    [InlineData("#S#", "#x#", 2)]
    [InlineData("###", "#.#", 2)]
    public void A_broken_maze_names_its_line(string first, string second, int line)
    {
        var problem = Assert.Throws<MazeException>(() => Maze.Parse("broken", [first, second]));

        Assert.Equal(line, problem.Line);
    }
}
