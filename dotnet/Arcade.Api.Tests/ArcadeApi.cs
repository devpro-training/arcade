using Arcade.Data;
using Microsoft.AspNetCore.Hosting;
using Microsoft.AspNetCore.Mvc.Testing;
using Microsoft.AspNetCore.TestHost;
using Microsoft.EntityFrameworkCore;
using Microsoft.Extensions.DependencyInjection;
using Microsoft.Extensions.Time.Testing;

namespace Arcade.Api.Tests;

public class ArcadeApi : WebApplicationFactory<Program>, IAsyncLifetime
{
    private readonly DirectoryInfo _folder = Directory.CreateTempSubdirectory("arcade-");

    public FakeTimeProvider Clock { get; } = new(new DateTimeOffset(2026, 12, 29, 20, 0, 0, TimeSpan.Zero));

    public async ValueTask InitializeAsync()
    {
        foreach (var maze in new[] { "north", "south" })
        {
            await File.WriteAllTextAsync(Path.Combine(_folder.FullName, $"{maze}.txt"), "####\n#S.#\n####\n");
        }

        await using var scope = Services.CreateAsyncScope();
        await scope.ServiceProvider.GetRequiredService<ArcadeDb>().Database.MigrateAsync();
    }

    public override async ValueTask DisposeAsync()
    {
        await base.DisposeAsync();
        _folder.Delete(recursive: true);
        GC.SuppressFinalize(this);
    }

    protected override void ConfigureWebHost(IWebHostBuilder builder)
    {
        var database = Path.Combine(_folder.FullName, "arcade.db");

        builder.UseSetting("Arcade:MazeFolder", _folder.FullName);
        builder.UseSetting("ConnectionStrings:Arcade", $"Data Source={database};Pooling=False");
        builder.ConfigureTestServices(services => services.AddSingleton<TimeProvider>(Clock));
    }
}
