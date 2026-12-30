using System.Security.Claims;
using Arcade.Data;
using Microsoft.AspNetCore.Http.HttpResults;
using Microsoft.EntityFrameworkCore;

namespace Arcade.Api;

public record SavedRoundAnswer(int Id, string Maze, int Points, DateTimeOffset? PlayedAt);

public static class RoundEndpoints
{
    public static void MapRounds(this IEndpointRouteBuilder app)
    {
        var rounds = app.MapGroup("/rounds").WithTags("Rounds");

        rounds.MapGet("/", ListAsync);
        rounds.MapDelete("/{id:int}", DeleteAsync).ProducesProblem(StatusCodes.Status404NotFound);
    }

    private static async Task<Ok<List<SavedRoundAnswer>>> ListAsync(ClaimsPrincipal user, ArcadeDb db) =>
        TypedResults.Ok(await db.Rounds
            .Where(round => round.Player.Name == user.Identity!.Name)
            .OrderByDescending(round => round.Id)
            .Take(100)
            .Select(round => new SavedRoundAnswer(round.Id, round.Maze, round.Points, round.PlayedAt))
            .ToListAsync());

    private static async Task<Results<NoContent, ProblemHttpResult>> DeleteAsync(int id, ClaimsPrincipal user, ArcadeDb db, TableNews news)
    {
        var deleted = await db.Rounds
            .Where(round => round.Id == id && round.Player.Name == user.Identity!.Name)
            .ExecuteDeleteAsync();
        news.Tell();

        return deleted == 0
            ? TypedResults.Problem($"No round {id}", statusCode: StatusCodes.Status404NotFound)
            : TypedResults.NoContent();
    }
}
