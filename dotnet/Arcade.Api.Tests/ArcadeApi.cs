using System.Net.Http.Json;
using System.Security.Claims;
using Arcade.Data;
using Microsoft.AspNetCore.Hosting;
using Microsoft.AspNetCore.Identity;
using Microsoft.AspNetCore.Mvc.Testing;
using Microsoft.AspNetCore.TestHost;
using Microsoft.EntityFrameworkCore;
using Microsoft.Extensions.DependencyInjection;
using Microsoft.Extensions.Time.Testing;

namespace Arcade.Api.Tests;

public class ArcadeApi : WebApplicationFactory<Program>, IAsyncLifetime
{
    public const string Password = "a ghost ate my cherry";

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

    public async Task<HttpClient> SignInAsync(string name, bool referee = false)
    {
        var client = CreateClient();
        var credentials = new Credentials(name, Password);

        (await client.PostAsJsonAsync("/account/register", credentials)).EnsureSuccessStatusCode();

        if (referee)
        {
            await using var scope = Services.CreateAsyncScope();
            var users = scope.ServiceProvider.GetRequiredService<UserManager<IdentityUser>>();
            var user = await users.FindByNameAsync(name);
            await users.AddClaimAsync(user!, new Claim(Security.Role, Security.Referee));
        }

        (await client.PostAsJsonAsync("/account/sign-in", credentials)).EnsureSuccessStatusCode();

        return client;
    }

    protected override void ConfigureWebHost(IWebHostBuilder builder)
    {
        var database = Path.Combine(_folder.FullName, "arcade.db");

        builder.UseSetting("Arcade:MazeFolder", _folder.FullName);
        builder.UseSetting("ConnectionStrings:Arcade", $"Data Source={database};Pooling=False");
        builder.ConfigureTestServices(services => services.AddSingleton<TimeProvider>(Clock));
    }
}
