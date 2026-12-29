using System.Net;
using System.Net.Http.Json;

namespace Arcade.Api.Tests;

public class AccountEndpointsTests(ArcadeApi api) : IClassFixture<ArcadeApi>
{
    private readonly CancellationToken _stop = TestContext.Current.CancellationToken;

    [Fact]
    public async Task A_short_password_is_refused()
    {
        using var client = api.CreateClient();

        var answer = await client.PostAsJsonAsync("/account/register", new Credentials("ada", "Pa$$w0rd"), _stop);

        Assert.Equal(HttpStatusCode.BadRequest, answer.StatusCode);
    }

    [Fact]
    public async Task Five_wrong_passwords_lock_the_account()
    {
        using var grace = await api.SignInAsync("grace");

        for (var attempt = 0; attempt < 5; attempt++)
        {
            await grace.PostAsJsonAsync("/account/sign-in", new Credentials("grace", "wrong"), _stop);
        }

        var answer = await grace.PostAsJsonAsync("/account/sign-in", new Credentials("grace", ArcadeApi.Password), _stop);

        Assert.Equal(HttpStatusCode.Unauthorized, answer.StatusCode);
    }

    [Fact]
    public async Task Fifteen_days_without_a_visit_end_the_session()
    {
        using var linus = await api.SignInAsync("linus");

        Assert.Equal(HttpStatusCode.OK, (await linus.GetAsync("/account", _stop)).StatusCode);
        api.Clock.Advance(TimeSpan.FromDays(15));
        Assert.Equal(HttpStatusCode.Unauthorized, (await linus.GetAsync("/account", _stop)).StatusCode);
    }
}
