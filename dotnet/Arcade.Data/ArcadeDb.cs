using Microsoft.AspNetCore.Identity;
using Microsoft.AspNetCore.Identity.EntityFrameworkCore;
using Microsoft.EntityFrameworkCore;

namespace Arcade.Data;

public class ArcadeDb : IdentityUserContext<IdentityUser>
{
    // opens a transaction for every save, because SQLite waits for its turn at the start of one, and fails at the end of a lone INSERT
    public ArcadeDb(DbContextOptions<ArcadeDb> options) : base(options) =>
        Database.AutoTransactionBehavior = AutoTransactionBehavior.Always;

    public DbSet<SavedPlayer> Players => Set<SavedPlayer>();

    public DbSet<SavedRound> Rounds => Set<SavedRound>();
}
