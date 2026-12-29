using System.ComponentModel.DataAnnotations;
using System.Security.Claims;
using Microsoft.AspNetCore.Http.HttpResults;
using Microsoft.AspNetCore.Identity;

namespace Arcade.Api;

public record Credentials(
    [Required, StringLength(20)] string Name,
    [Required, StringLength(100)] string Password);

public record AccountAnswer(string Name, bool Referee);

public static class AccountEndpoints
{
    public static void MapAccount(this IEndpointRouteBuilder app)
    {
        var account = app.MapGroup("/account").WithTags("Account");

        account.MapGet("/", (ClaimsPrincipal user) =>
            TypedResults.Ok(new AccountAnswer(user.Identity!.Name!, user.HasClaim(Security.Role, Security.Referee))));
        account.MapPost("/register", RegisterAsync).AllowAnonymous();
        account.MapPost("/sign-in", SignInAsync).AllowAnonymous().ProducesProblem(StatusCodes.Status401Unauthorized);
        account.MapPost("/sign-out", SignOutAsync);
    }

    private static async Task<Results<Created, ValidationProblem>> RegisterAsync(
        Credentials credentials, UserManager<IdentityUser> users)
    {
        var result = await users.CreateAsync(new IdentityUser(credentials.Name), credentials.Password);

        return result.Succeeded
            ? TypedResults.Created()
            : TypedResults.ValidationProblem(
                result.Errors.ToDictionary(error => error.Code, error => new[] { error.Description }));
    }

    private static async Task<Results<NoContent, ProblemHttpResult>> SignInAsync(
        Credentials credentials, SignInManager<IdentityUser> door)
    {
        var result = await door.PasswordSignInAsync(
            credentials.Name, credentials.Password, isPersistent: false, lockoutOnFailure: true);

        return result.Succeeded
            ? TypedResults.NoContent()
            : TypedResults.Problem("The name or the password is wrong, or the account is locked for a few minutes",
                statusCode: StatusCodes.Status401Unauthorized);
    }

    private static async Task<NoContent> SignOutAsync(SignInManager<IdentityUser> door)
    {
        await door.SignOutAsync();
        return TypedResults.NoContent();
    }
}
