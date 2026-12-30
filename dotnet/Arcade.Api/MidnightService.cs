using Arcade.Game;
using Microsoft.AspNetCore.SignalR;

namespace Arcade.Api;

public class MidnightService(
    IServiceScopeFactory scopes, IHubContext<LiveHub, IScreen> screens, TimeProvider clock, ILogger<MidnightService> logger)
    : BackgroundService
{
    protected override async Task ExecuteAsync(CancellationToken stoppingToken)
    {
        while (!stoppingToken.IsCancellationRequested)
        {
            var now = clock.GetUtcNow();
            await Task.Delay(now.UtcDateTime.Date.AddDays(1) - now.UtcDateTime, clock, stoppingToken);

            try
            {
                await AnnounceAsync();
            }
            catch (Exception problem)
            {
                // stays alive, because an exception that leaves this method stops the whole server
                logger.LogError(problem, "The screens did not get the maze of the day");
            }
        }
    }

    private async Task AnnounceAsync()
    {
        await using var scope = scopes.CreateAsyncScope();

        if (await scope.ServiceProvider.GetRequiredService<DailyMaze>().PickAsync() is { } maze)
        {
            logger.LogInformation("The maze of the day is {Maze}", maze.Name);
            await screens.Clients.All.MazeOfTheDay(maze.Name);
        }
    }
}
