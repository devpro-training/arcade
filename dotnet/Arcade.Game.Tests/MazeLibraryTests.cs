namespace Arcade.Game.Tests;

public sealed class MazeLibraryTests : IDisposable
{
    private readonly DirectoryInfo _folder = Directory.CreateTempSubdirectory("arcade-");

    public void Dispose() => _folder.Delete(recursive: true);

    [Fact]
    public async Task The_mazes_of_a_folder_are_sorted_by_name()
    {
        foreach (var file in new[] { "north.txt", "east.txt", "notes.md" })
        {
            await File.WriteAllTextAsync(
                Path.Combine(_folder.FullName, file), "####\n#S.#\n####\n", TestContext.Current.CancellationToken);
        }

        var mazes = await new MazeLibrary(_folder.FullName).LoadAsync();

        Assert.Equal(["east", "north"], mazes.Select(maze => maze.Name));
    }
}
