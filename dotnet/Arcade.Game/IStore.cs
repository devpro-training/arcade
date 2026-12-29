namespace Arcade.Game;

public interface IStore<T>
{
    Task<List<T>> LoadAsync();

    Task SaveAsync(IEnumerable<T> items);
}
