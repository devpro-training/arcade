namespace Arcade.Game;

public record Score(string Player, string Maze, int Points, string Moves, DateTimeOffset? PlayedAt = null);
