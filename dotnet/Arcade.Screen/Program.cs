using System.Net.Http.Json;
using Arcade.Game;
using Microsoft.AspNetCore.SignalR.Client;

var address = new Uri(args.FirstOrDefault() ?? "http://127.0.0.1:5080");
using var http = new HttpClient { BaseAddress = address };

await using var live = new HubConnectionBuilder()
    .WithUrl(new Uri(address, "/live"))
    .WithAutomaticReconnect(new NeverStop())
    .Build();

live.On<List<Score>>("TableChanged", Show);
live.On<string>("MazeOfTheDay", maze => Say($"The maze of the day is {maze}"));

live.Reconnecting += _ =>
{
    Say("The server is gone, and this screen tries again");
    return Task.CompletedTask;
};

live.Reconnected += async _ =>
{
    // asks for everything again, because nobody keeps the messages that this screen did not see
    Say("The server is back");
    await LoadAsync();
};

await live.StartAsync();
Say("This screen is live");
await LoadAsync();

// stops the wait and not the program, so the connection closes properly
var closed = new TaskCompletionSource();
Console.CancelKeyPress += (_, key) =>
{
    key.Cancel = true;
    closed.TrySetResult();
};
await closed.Task;
Say("This screen is closed");

async Task LoadAsync()
{
    var today = await http.GetFromJsonAsync<Today>("/mazes/today");
    Say($"The maze of the day is {today?.Name}");
    Show(await http.GetFromJsonAsync<List<Score>>("/scores") ?? []);
}

void Show(List<Score> table)
{
    Say(table.Count == 0 ? "Nobody played yet" : "The best scores");

    foreach (var score in table)
    {
        Console.WriteLine($"  {score.Points,4}  {score.Player,-20} {score.Maze}");
    }
}

void Say(string text) => Console.WriteLine($"{DateTime.Now:HH:mm:ss} {text}");

internal record Today(string Name);

internal class NeverStop : IRetryPolicy
{
    // waits a random time, because all the screens lose the server at the same moment
    public TimeSpan? NextRetryDelay(RetryContext context) => TimeSpan.FromMilliseconds(Random.Shared.Next(1000, 5000));
}
