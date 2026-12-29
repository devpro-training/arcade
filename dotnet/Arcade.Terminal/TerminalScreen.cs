using Arcade.Game;
using Microsoft.Extensions.Logging;
using Microsoft.Extensions.Options;

namespace Arcade.Terminal;

public class TerminalScreen(Cabinet cabinet, IOptions<ArcadeOptions> options, ILogger<TerminalScreen> logger)
{
    public async Task<int> ShowAsync(IReadOnlyList<string> words)
    {
        if (words is [var mazeName, var playerName, var moves])
        {
            logger.LogInformation("{Player} enters the maze {Maze}", playerName, mazeName);

            var player = new Player(playerName);

            if (await cabinet.PlayAsync(mazeName, player, moves) is not { } outcome)
            {
                Console.WriteLine($"No maze {mazeName} in the folder {options.Value.MazeFolder}");
                return 1;
            }

            Console.WriteLine($"{player.DisplayName} {Describe(outcome)}: {outcome.Score} points");
        }

        foreach (var (rank, score) in (await cabinet.TopAsync(options.Value.TableSize)).Index())
        {
            Console.WriteLine($"{rank + 1}. {score.Player,-10} {score.Maze,-10} {score.Points,5}");
        }

        return 0;
    }

    private static string Describe(Outcome outcome) => outcome switch
    {
        Cleared => "clears the maze",
        Caught { Where: var where } => $"meets the ghost at row {where.Row}, column {where.Column}",
        Stopped { DotsLeft: 1 } => "leaves one dot behind",
        Stopped { DotsLeft: var dots } => $"leaves {dots} dots behind",
        _ => throw new InvalidOperationException($"Unknown outcome: {outcome}")
    };
}
