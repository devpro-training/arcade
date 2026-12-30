using System.Net.Http.Json;
using System.Threading.Channels;
using Arcade.Game;
using Microsoft.AspNetCore.Http.Connections;
using Microsoft.AspNetCore.SignalR.Client;

namespace Arcade.Api.Tests;

public class LiveTests(ArcadeApi api) : IClassFixture<ArcadeApi>
{
    private readonly CancellationToken _stop = TestContext.Current.CancellationToken;

    [Fact]
    public async Task A_new_round_reaches_the_screen_of_a_visitor()
    {
        await using var screen = Connect();
        var tables = Channel.CreateUnbounded<List<Score>>();
        screen.On<List<Score>>("TableChanged", table => tables.Writer.TryWrite(table));
        await screen.StartAsync(_stop);
        using var ada = await api.SignInAsync("ada");

        await ada.PostAsJsonAsync("/scores", new RoundRequest("north", "R"), _stop);
        var table = await tables.Reader.ReadAsync(_stop).AsTask().WaitAsync(TimeSpan.FromSeconds(10), _stop);

        Assert.Equal("ada", Assert.Single(table).Player);
    }

    [Fact]
    public async Task Midnight_brings_another_maze()
    {
        await using var screen = Connect();
        var mazes = Channel.CreateUnbounded<string>();
        screen.On<string>("MazeOfTheDay", maze => mazes.Writer.TryWrite(maze));
        await screen.StartAsync(_stop);

        var today = await TodayAsync();
        api.Clock.Advance(TimeSpan.FromHours(4));
        var announced = await mazes.Reader.ReadAsync(_stop).AsTask().WaitAsync(TimeSpan.FromSeconds(10), _stop);

        Assert.NotEqual(today, announced);
        Assert.Equal(await TodayAsync(), announced);
    }

    private async Task<string> TodayAsync()
    {
        using var visitor = api.CreateClient();
        return (await visitor.GetFromJsonAsync<MazeAnswer>("/mazes/today", _stop))!.Name;
    }

    private HubConnection Connect() => new HubConnectionBuilder()
        .WithUrl(new Uri(api.Server.BaseAddress, "live"), options =>
        {
            // goes through the server in memory, which has no port for a WebSocket
            options.Transports = HttpTransportType.LongPolling;
            options.HttpMessageHandlerFactory = _ => api.Server.CreateHandler();
        })
        .Build();
}
