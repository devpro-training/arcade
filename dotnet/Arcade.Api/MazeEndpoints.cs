using Arcade.Game;
using Microsoft.AspNetCore.Http.HttpResults;

namespace Arcade.Api;

public record MazeAnswer(string Name, int Dots, Position Start, IReadOnlyList<string> Rows);

public static class MazeEndpoints
{
    public static void MapMazes(this IEndpointRouteBuilder app)
    {
        var mazes = app.MapGroup("/mazes").WithTags("Mazes").AllowAnonymous();

        mazes.MapGet("/", ListAsync);
        mazes.MapGet("/today", TodayAsync).ProducesProblem(StatusCodes.Status404NotFound);
        mazes.MapGet("/{name}", FindAsync).ProducesProblem(StatusCodes.Status404NotFound);
    }

    private static async Task<Ok<List<MazeAnswer>>> ListAsync(IMazeSource source) =>
        TypedResults.Ok((await source.LoadAsync()).Select(ToAnswer).ToList());

    private static async Task<Results<Ok<MazeAnswer>, ProblemHttpResult>> FindAsync(string name, IMazeSource source)
    {
        var maze = (await source.LoadAsync()).FirstOrDefault(maze => maze.Name == name);

        return maze is null
            ? TypedResults.Problem($"No maze {name}", statusCode: StatusCodes.Status404NotFound)
            : TypedResults.Ok(ToAnswer(maze));
    }

    private static async Task<Results<Ok<MazeAnswer>, ProblemHttpResult>> TodayAsync(DailyMaze daily) =>
        await daily.PickAsync() is { } maze
            ? TypedResults.Ok(ToAnswer(maze))
            : TypedResults.Problem("No maze today", statusCode: StatusCodes.Status404NotFound);

    private static MazeAnswer ToAnswer(Maze maze) => new(maze.Name, maze.DotsLeft, maze.Start, maze.Rows);
}
