namespace Arcade.Game.Tests;

public class PlayerTests
{
    [Fact]
    public void A_nickname_replaces_the_name()
    {
        Assert.Equal("amazing", new Player("grace", "amazing").DisplayName);
    }
}
