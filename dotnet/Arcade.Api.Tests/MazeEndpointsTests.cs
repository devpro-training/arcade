using System.Net.Http.Json;

namespace Arcade.Api.Tests;

public class MazeEndpointsTests(ArcadeApi api) : IClassFixture<ArcadeApi>
{
    private readonly HttpClient _client = api.CreateClient();
    private readonly CancellationToken _stop = TestContext.Current.CancellationToken;

    [Fact]
    public async Task The_maze_of_today_is_another_one_tomorrow()
    {
        var today = await _client.GetFromJsonAsync<MazeAnswer>("/mazes/today", _stop);
        api.Clock.Advance(TimeSpan.FromDays(1));
        var tomorrow = await _client.GetFromJsonAsync<MazeAnswer>("/mazes/today", _stop);

        Assert.Equal(["north", "south"], new[] { today!.Name, tomorrow!.Name }.Order());
    }
}
