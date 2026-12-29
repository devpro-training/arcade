using System.ComponentModel.DataAnnotations;
using Arcade.Game;
using Microsoft.AspNetCore.Http.HttpResults;

namespace Arcade.Api;

public record RoundRequest(
    [Required, StringLength(20)] string Player,
    [Required] string Maze,
    [Required, StringLength(1000), RegularExpression("^[UDLR]*$", ErrorMessage = "The moves are the letters U, D, L and R.")]
    string Moves);

public record RoundAnswer(string Player, string Maze, int Points, string Ending);

public static class ScoreEndpoints
{
    public static void MapScores(this IEndpointRouteBuilder app)
    {
        var scores = app.MapGroup("/scores").WithTags("Scores");

        scores.MapGet("/", TopAsync).ProducesValidationProblem();
        scores.MapPost("/", PlayAsync)
            .ProducesValidationProblem()
            .ProducesProblem(StatusCodes.Status404NotFound);
    }

    private static async Task<Ok<IReadOnlyList<Score>>> TopAsync(Cabinet cabinet, [Range(1, 100)] int top = 5) =>
        TypedResults.Ok(await cabinet.TopAsync(top));

    private static async Task<Results<Created<RoundAnswer>, ProblemHttpResult>> PlayAsync(
        RoundRequest round, Cabinet cabinet)
    {
        var outcome = await cabinet.PlayAsync(round.Maze, new Player(round.Player), round.Moves);

        if (outcome is null)
        {
            return TypedResults.Problem($"No maze {round.Maze}", statusCode: StatusCodes.Status404NotFound);
        }

        var ending = outcome switch
        {
            Cleared => "cleared",
            Caught => "caught",
            _ => "stopped"
        };

        return TypedResults.Created((string?)null, new RoundAnswer(round.Player, round.Maze, outcome.Score, ending));
    }
}
