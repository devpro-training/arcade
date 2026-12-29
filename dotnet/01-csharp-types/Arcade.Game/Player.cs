namespace Arcade.Game;

public record Player(string Name, string? Nickname = null)
{
    public string DisplayName => Nickname ?? Name;
}
