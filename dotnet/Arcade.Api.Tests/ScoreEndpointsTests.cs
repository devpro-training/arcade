using System.Net;
using System.Net.Http.Json;
using Arcade.Game;

namespace Arcade.Api.Tests;

public class ScoreEndpointsTests(ArcadeApi api) : IClassFixture<ArcadeApi>
{
    private readonly HttpClient _client = api.CreateClient();
    private readonly CancellationToken _stop = TestContext.Current.CancellationToken;

    [Fact]
    public async Task A_round_appears_in_the_table()
    {
        var answer = await _client.PostAsJsonAsync("/scores", new RoundRequest("ada", "north", "R"), _stop);
        var table = await _client.GetFromJsonAsync<List<Score>>("/scores", _stop);

        Assert.Equal(HttpStatusCode.Created, answer.StatusCode);
        Assert.Equal(20, Assert.Single(table!, score => score.Player == "ada").Points);
    }

    [Theory]
    [InlineData("ada", "north", "RX", HttpStatusCode.BadRequest)]
    [InlineData("", "north", "R", HttpStatusCode.BadRequest)]
    [InlineData("ada", "moon", "R", HttpStatusCode.NotFound)]
    public async Task A_wrong_round_gets_a_clear_refusal(string player, string maze, string moves, HttpStatusCode expected)
    {
        var answer = await _client.PostAsJsonAsync("/scores", new RoundRequest(player, maze, moves), _stop);

        Assert.Equal(expected, answer.StatusCode);
        Assert.Equal("application/problem+json", answer.Content.Headers.ContentType?.MediaType);
    }

    [Theory]
    [InlineData(0, HttpStatusCode.BadRequest)]
    [InlineData(1, HttpStatusCode.OK)]
    [InlineData(100, HttpStatusCode.OK)]
    [InlineData(101, HttpStatusCode.BadRequest)]
    public async Task The_table_has_from_1_to_100_lines(int top, HttpStatusCode expected)
    {
        var answer = await _client.GetAsync($"/scores?top={top}", _stop);

        Assert.Equal(expected, answer.StatusCode);
    }
}
