using Arcade.Game;
using Microsoft.AspNetCore.SignalR;

namespace Arcade.Api;

public class TableService(
    TableNews news, IServiceScopeFactory scopes, IHubContext<LiveHub, IScreen> screens, ILogger<TableService> logger)
    : BackgroundService
{
    protected override async Task ExecuteAsync(CancellationToken stoppingToken)
    {
        await foreach (var _ in news.ListenAsync(stoppingToken))
        {
            try
            {
                // opens a scope for each table, because this service lives as long as the server, and a DbContext must be short
                await using var scope = scopes.CreateAsyncScope();
                var table = await scope.ServiceProvider.GetRequiredService<Cabinet>().TopAsync(5);
                await screens.Clients.All.TableChanged(table);
            }
            catch (Exception problem) when (problem is not OperationCanceledException)
            {
                // stays alive, because an exception that leaves this method stops the whole server
                logger.LogError(problem, "The screens did not get the new table");
            }
        }
    }
}
