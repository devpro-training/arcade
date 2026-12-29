namespace Arcade.Game.Tests;

public class RoundTests
{
    [Fact]
    public void A_perfect_round_clears_the_maze()
    {
        Assert.Equal(new Cleared(180), new Round().Play("DDUURRDDRRUURRD"));
    }

    [Fact]
    public void A_wall_stops_the_player()
    {
        Assert.Equal(new Stopped(10, 13), new Round().Play("ULUL"));
    }

    [Fact]
    public void The_ghost_ends_the_round()
    {
        Assert.Equal(new Caught(160, new Position(3, 7)), new Round().Play("RRDDRRUURRDD"));
    }
}
