using System.Text.Json.Serialization;
using Arcade.Api;
using Arcade.Data;
using Arcade.Game;
using Microsoft.EntityFrameworkCore;
using Microsoft.Extensions.Options;

var builder = WebApplication.CreateBuilder(args);

builder.Services.AddOptions<ArcadeOptions>().BindConfiguration("Arcade");
builder.Services.AddSingleton<IMazeSource>(services =>
    new MazeLibrary(services.GetRequiredService<IOptions<ArcadeOptions>>().Value.MazeFolder));
builder.Services.AddDbContext<ArcadeDb>(options =>
    options.UseSqlite(builder.Configuration.GetConnectionString("Arcade")));
builder.Services.AddSingleton(TimeProvider.System);
builder.Services.AddScoped<IScoreTable, ScoreTable>();
builder.Services.AddScoped<Cabinet>();
builder.Services.AddScoped<DailyMaze>();

builder.Services.AddSignalR();
builder.Services.AddSingleton<TableNews>();
builder.Services.AddHostedService<TableService>();
builder.Services.AddHostedService<MidnightService>();

builder.Services.AddSecurity();
builder.Services.AddValidation();
builder.Services.AddProblemDetails();
builder.Services.AddOpenApi();
builder.Services.ConfigureHttpJsonOptions(options =>
    options.SerializerOptions.NumberHandling = JsonNumberHandling.Strict);

var app = builder.Build();

app.UseExceptionHandler();
app.UseStatusCodePages();
app.UseAuthentication();
app.UseAuthorization();

app.MapOpenApi().AllowAnonymous();
app.MapAccount();
app.MapMazes();
app.MapScores();
app.MapRounds();
app.MapHub<LiveHub>("/live").AllowAnonymous();

app.Run();
