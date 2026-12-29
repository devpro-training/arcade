namespace Arcade.Game;

public static class MazeLibrary
{
    public static async Task<IReadOnlyList<Maze>> LoadAsync(string folder)
    {
        var files = Directory.EnumerateFiles(folder, "*.txt").Order();
        return await Task.WhenAll(files.Select(LoadOneAsync));
    }

    private static async Task<Maze> LoadOneAsync(string file)
    {
        var lines = await File.ReadAllLinesAsync(file);
        return Maze.Parse(Path.GetFileNameWithoutExtension(file), lines);
    }
}
