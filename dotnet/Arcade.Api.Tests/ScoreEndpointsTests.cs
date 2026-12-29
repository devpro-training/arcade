using System.Net;
using System.Net.Http.Json;
using Arcade.Game;

namespace Arcade.Api.Tests;

public class ScoreEndpointsTests(ArcadeApi api) : IClassFixture<ArcadeApi>
{
    private readonly CancellationToken _stop = TestContext.Current.CancellationToken;

    [Fact]
    public async Task A_round_appears_in_the_table()
    {
        using var ada = await api.SignInAsync("ada");

        var answer = await ada.PostAsJsonAsync("/scores", new RoundRequest("north", "R"), _stop);
        var table = await ada.GetFromJsonAsync<List<Score>>("/scores", _stop);

        Assert.Equal(HttpStatusCode.Created, answer.StatusCode);
        Assert.Equal(20, Assert.Single(table!, score => score.Player == "ada").Points);
    }

    [Fact]
    public async Task Nobody_plays_under_the_name_of_another_player()
    {
        using var mallory = await api.SignInAsync("mallory");

        var answer = await mallory.PostAsJsonAsync("/scores", new { player = "grace", maze = "north", moves = "R" }, _stop);
        var round = await answer.Content.ReadFromJsonAsync<RoundAnswer>(_stop);

        Assert.Equal("mallory", round!.Player);
    }

    [Theory]
    [InlineData("rosa", "north", "RX", HttpStatusCode.BadRequest)]
    [InlineData("kim", "", "R", HttpStatusCode.BadRequest)]
    [InlineData("linus", "moon", "R", HttpStatusCode.NotFound)]
    public async Task A_wrong_round_gets_a_clear_refusal(string player, string maze, string moves, HttpStatusCode expected)
    {
        using var client = await api.SignInAsync(player);

        var answer = await client.PostAsJsonAsync("/scores", new RoundRequest(maze, moves), _stop);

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
        using var visitor = api.CreateClient();

        var answer = await visitor.GetAsync($"/scores?top={top}", _stop);

        Assert.Equal(expected, answer.StatusCode);
    }
}
