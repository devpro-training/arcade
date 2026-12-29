using Arcade.Game;
using Arcade.Terminal;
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
builder.Services.AddSingleton<IStore<Score>>(services =>
    new JsonStore<Score>(services.GetRequiredService<IOptions<ArcadeOptions>>().Value.ScoreFile));
builder.Services.AddSingleton<Cabinet>();
builder.Services.AddSingleton<TerminalScreen>();

using var host = builder.Build();

try
{
    var words = args.Where(word => !word.StartsWith("--")).ToList();
    return await host.Services.GetRequiredService<TerminalScreen>().ShowAsync(words);
}
catch (Exception problem) when (problem is MazeException or OptionsValidationException)
{
    Console.WriteLine(problem.Message);
    return 1;
}
