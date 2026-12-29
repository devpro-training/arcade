using Arcade.Game;

var moves = args is [var first, ..] ? first : "";
var player = new Player("Ada Lovelace", "ada");
var outcome = new Round().Play(moves);

var message = outcome switch
{
    Cleared => "clears the maze",
    Caught { Where: var where } => $"meets the ghost at row {where.Row}, column {where.Column}",
    Stopped { DotsLeft: 1 } => "leaves one dot behind",
    Stopped { DotsLeft: var dots } => $"leaves {dots} dots behind",
    _ => throw new InvalidOperationException($"Unknown outcome: {outcome}")
};

Console.WriteLine($"{player.DisplayName} {message}: {outcome.Score} points");
