namespace Arcade.Game.Tests;

public class RoundTests
{
    private readonly Round _round = new(Maze.Parse("first",
    [
        "#########",
        "#S..#..c#",
        "#.#.#.#.#",
        "#.#...#G#",
        "#########"
    ]));

    [Fact]
    public void A_perfect_round_clears_the_maze()
    {
        Assert.Equal(new Cleared(180), _round.Play("DDUURRDDRRUURRD"));
    }

    [Fact]
    public void A_wall_stops_the_player()
    {
        Assert.Equal(new Stopped(10, 13), _round.Play("ULUL"));
    }

    [Fact]
    public void Small_letters_move_the_player()
    {
        Assert.Equal(new Cleared(180), _round.Play("dduurrddrruurrd"));
    }

    [Fact]
    public void The_ghost_ends_the_round()
    {
        Assert.Equal(new Caught(160, new Position(3, 7)), _round.Play("RRDDRRUURRDD"));
    }
}
