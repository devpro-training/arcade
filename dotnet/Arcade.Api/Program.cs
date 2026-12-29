using System.Text.Json.Serialization;
using Arcade.Api;
using Arcade.Game;
using Microsoft.Extensions.Options;

var builder = WebApplication.CreateBuilder(args);

builder.Services.AddOptions<ArcadeOptions>().BindConfiguration("Arcade");
builder.Services.AddSingleton<IMazeSource>(services =>
    new MazeLibrary(services.GetRequiredService<IOptions<ArcadeOptions>>().Value.MazeFolder));
builder.Services.AddSingleton<IStore<Score>>(services =>
    new JsonStore<Score>(services.GetRequiredService<IOptions<ArcadeOptions>>().Value.ScoreFile));
builder.Services.AddSingleton<Cabinet>();

builder.Services.AddValidation();
builder.Services.AddProblemDetails();
builder.Services.AddOpenApi();
builder.Services.ConfigureHttpJsonOptions(options =>
    options.SerializerOptions.NumberHandling = JsonNumberHandling.Strict);

var app = builder.Build();

app.UseExceptionHandler();
app.UseStatusCodePages();

app.MapOpenApi();
app.MapMazes();
app.MapScores();

app.Run();
