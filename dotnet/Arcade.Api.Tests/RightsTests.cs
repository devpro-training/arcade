using System.Net;
using System.Net.Http.Json;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Routing;
using Microsoft.Extensions.DependencyInjection;

namespace Arcade.Api.Tests;

public class RightsTests(ArcadeApi api) : IClassFixture<ArcadeApi>
{
    private readonly CancellationToken _stop = TestContext.Current.CancellationToken;

    [Fact]
    public async Task A_player_deletes_only_their_own_rounds()
    {
        using var ada = await api.SignInAsync("ada");
        using var mallory = await api.SignInAsync("mallory");
        await ada.PostAsJsonAsync("/scores", new RoundRequest("north", "R"), _stop);
        var round = Assert.Single((await ada.GetFromJsonAsync<List<SavedRoundAnswer>>("/rounds", _stop))!);

        Assert.Equal(HttpStatusCode.NotFound, (await mallory.DeleteAsync($"/rounds/{round.Id}", _stop)).StatusCode);
        Assert.Equal(HttpStatusCode.NoContent, (await ada.DeleteAsync($"/rounds/{round.Id}", _stop)).StatusCode);
    }

    [Fact]
    public async Task Only_a_referee_removes_a_player_from_the_table()
    {
        using var visitor = api.CreateClient();
        using var kim = await api.SignInAsync("kim");
        using var grace = await api.SignInAsync("grace", referee: true);
        await kim.PostAsJsonAsync("/scores", new RoundRequest("north", "R"), _stop);

        Assert.Equal(HttpStatusCode.Unauthorized, (await visitor.DeleteAsync("/scores/kim", _stop)).StatusCode);
        Assert.Equal(HttpStatusCode.Forbidden, (await kim.DeleteAsync("/scores/kim", _stop)).StatusCode);
        Assert.Equal(HttpStatusCode.NoContent, (await grace.DeleteAsync("/scores/kim", _stop)).StatusCode);
    }

    [Fact]
    public async Task An_unknown_address_gives_a_status_and_no_redirect()
    {
        using var visitor = api.CreateClient();

        Assert.Equal(HttpStatusCode.Unauthorized, (await visitor.GetAsync("/nothing", _stop)).StatusCode);
    }

    [Fact]
    public void Only_these_addresses_are_open()
    {
        var open = api.Services.GetRequiredService<EndpointDataSource>().Endpoints
            .OfType<RouteEndpoint>()
            .Where(endpoint => endpoint.Metadata.GetMetadata<IAllowAnonymous>() is not null)
            .Select(endpoint => $"{endpoint.Metadata.GetMetadata<HttpMethodMetadata>()?.HttpMethods[0]} {endpoint.RoutePattern.RawText}");

        Assert.Equal(
            [
                " /live",
                " /live/negotiate",
                "GET /mazes/",
                "GET /mazes/today",
                "GET /mazes/{name}",
                "GET /openapi/{documentName}.json",
                "GET /scores/",
                "POST /account/register",
                "POST /account/sign-in"
            ],
            open.Order(StringComparer.Ordinal));
    }
}
