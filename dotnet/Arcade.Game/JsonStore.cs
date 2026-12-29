using System.Text.Json;

namespace Arcade.Game;

public class JsonStore<T>(string path) : IStore<T>
{
    public async Task<List<T>> LoadAsync()
    {
        if (!File.Exists(path))
        {
            return [];
        }

        await using var file = File.OpenRead(path);
        return await JsonSerializer.DeserializeAsync<List<T>>(file) ?? [];
    }

    public async Task SaveAsync(IEnumerable<T> items)
    {
        await using var file = File.Create(path);
        await JsonSerializer.SerializeAsync(file, items);
    }
}
