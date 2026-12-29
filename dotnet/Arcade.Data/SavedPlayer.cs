using System.ComponentModel.DataAnnotations;
using Microsoft.EntityFrameworkCore;

namespace Arcade.Data;

[Index(nameof(Name), IsUnique = true)]
public class SavedPlayer
{
    public int Id { get; set; }

    [MaxLength(20)]
    public required string Name { get; set; }

    public List<SavedRound> Rounds { get; } = [];
}
