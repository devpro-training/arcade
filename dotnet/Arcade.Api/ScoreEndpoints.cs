using System.ComponentModel.DataAnnotations;
using System.Security.Claims;
using Arcade.Data;
using Arcade.Game;
using Microsoft.AspNetCore.Http.HttpResults;
using Microsoft.EntityFrameworkCore;

namespace Arcade.Api;

public record RoundRequest(
    [Required] string Maze,
    [Required, StringLength(1000), RegularExpression("^[UDLR]*$", ErrorMessage = "The moves are the letters U, D, L and R.")]
    string Moves);

public record RoundAnswer(string Player, string Maze, int Points, string Ending);

public static class ScoreEndpoints
{
    public static void MapScores(this IEndpointRouteBuilder app)
    {
        var scores = app.MapGroup("/scores").WithTags("Scores");

        scores.MapGet("/", TopAsync).AllowAnonymous().ProducesValidationProblem();
        scores.MapPost("/", PlayAsync)
            .ProducesValidationProblem()
            .ProducesProblem(StatusCodes.Status404NotFound);
        scores.MapDelete("/{player}", DeleteAsync)
            .RequireAuthorization(Security.Referee)
            .ProducesProblem(StatusCodes.Status404NotFound);
    }

    private static async Task<Ok<IReadOnlyList<Score>>> TopAsync(Cabinet cabinet, [Range(1, 100)] int top = 5) =>
        TypedResults.Ok(await cabinet.TopAsync(top));

    private static async Task<Results<Created<RoundAnswer>, ProblemHttpResult>> PlayAsync(
        RoundRequest round, ClaimsPrincipal user, Cabinet cabinet, TableNews news)
    {
        var player = new Player(user.Identity!.Name!);
        var outcome = await cabinet.PlayAsync(round.Maze, player, round.Moves);

        if (outcome is null)
        {
            return TypedResults.Problem($"No maze {round.Maze}", statusCode: StatusCodes.Status404NotFound);
        }

        news.Tell();

        var ending = outcome switch
        {
            Cleared => "cleared",
            Caught => "caught",
            _ => "stopped"
        };

        return TypedResults.Created((string?)null, new RoundAnswer(player.Name, round.Maze, outcome.Score, ending));
    }

    private static async Task<Results<NoContent, ProblemHttpResult>> DeleteAsync(string player, ArcadeDb db, TableNews news)
    {
        var deleted = await db.Players.Where(saved => saved.Name == player).ExecuteDeleteAsync();
        news.Tell();

        return deleted == 0
            ? TypedResults.Problem($"No player {player}", statusCode: StatusCodes.Status404NotFound)
            : TypedResults.NoContent();
    }
}
