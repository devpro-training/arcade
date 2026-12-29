using System.ComponentModel.DataAnnotations;

namespace Arcade.Data;

public class SavedRound
{
    public int Id { get; set; }

    public int PlayerId { get; set; }

    public SavedPlayer Player { get; set; } = null!;

    [MaxLength(100)]
    public required string Maze { get; set; }

    public int Points { get; set; }

    [MaxLength(1000)]
    public required string Moves { get; set; }

    public DateTimeOffset? PlayedAt { get; set; }
}
