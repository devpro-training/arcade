using Arcade.Game;
using Microsoft.AspNetCore.SignalR;

namespace Arcade.Api;

public interface IScreen
{
    Task TableChanged(IReadOnlyList<Score> table);

    Task MazeOfTheDay(string name);
}

public class LiveHub : Hub<IScreen>;
