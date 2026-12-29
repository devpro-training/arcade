using Arcade.Data;
using Arcade.Game;
using Arcade.Terminal;
using Microsoft.EntityFrameworkCore;
using Microsoft.Extensions.Configuration;
using Microsoft.Extensions.DependencyInjection;
using Microsoft.Extensions.Hosting;
using Microsoft.Extensions.Options;

var builder = Host.CreateApplicationBuilder(args);

builder.Services
    .AddOptions<ArcadeOptions>()
    .BindConfiguration("Arcade")
    .Validate(options => options.TableSize > 0, "Arcade:TableSize needs to be 1 or more");

builder.Services.AddSingleton<IMazeSource>(services =>
    new MazeLibrary(services.GetRequiredService<IOptions<ArcadeOptions>>().Value.MazeFolder));
builder.Services.AddDbContext<ArcadeDb>(options =>
    options.UseSqlite(builder.Configuration.GetConnectionString("Arcade")));
builder.Services.AddSingleton(TimeProvider.System);
builder.Services.AddScoped<IScoreTable, ScoreTable>();
builder.Services.AddScoped<Cabinet>();
builder.Services.AddScoped<TerminalScreen>();

using var host = builder.Build();
await using var scope = host.Services.CreateAsyncScope();

try
{
    var words = args.Where(word => !word.StartsWith("--")).ToList();
    return await scope.ServiceProvider.GetRequiredService<TerminalScreen>().ShowAsync(words);
}
catch (Exception problem) when (problem is MazeException or OptionsValidationException)
{
    Console.WriteLine(problem.Message);
    return 1;
}
