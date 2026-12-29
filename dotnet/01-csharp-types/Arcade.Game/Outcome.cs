namespace Arcade.Game;

public abstract record Outcome(int Score);
public record Cleared(int Score) : Outcome(Score);
public record Caught(int Score, Position Where) : Outcome(Score);
public record Stopped(int Score, int DotsLeft) : Outcome(Score);
