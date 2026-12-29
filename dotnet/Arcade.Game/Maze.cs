namespace Arcade.Game;

public class Maze
{
    private const string KnownTiles = "#.cGS";

    private readonly char[][] _tiles;

    private Maze(string name, char[][] tiles, Position start)
    {
        Name = name;
        Start = start;
        _tiles = tiles;
        DotsLeft = tiles.SelectMany(row => row).Count(tile => tile is '.' or 'c');
    }

    public string Name { get; }

    public Position Start { get; }

    public int DotsLeft { get; private set; }

    public IReadOnlyList<string> Rows => [.. _tiles.Select(row => new string(row))];

    public static Maze Parse(string name, IReadOnlyList<string> lines)
    {
        Position? start = null;

        for (var row = 0; row < lines.Count; row++)
        {
            if (lines[row].Length != lines[0].Length)
            {
                throw new MazeException(name, row + 1, "every line needs the same length");
            }

            for (var column = 0; column < lines[row].Length; column++)
            {
                var tile = lines[row][column];

                if (!KnownTiles.Contains(tile))
                {
                    throw new MazeException(name, row + 1, $"unknown tile '{tile}'");
                }

                if (tile == 'S')
                {
                    start = new Position(row, column);
                }
            }
        }

        return new Maze(
            name,
            [.. lines.Select(line => line.Replace('S', '.').ToCharArray())],
            start ?? throw new MazeException(name, lines.Count, "the maze has no start, S"));
    }

    public char Look(Position position) => _tiles[position.Row][position.Column];

    public int Eat(Position position)
    {
        var points = Look(position) switch
        {
            '.' => 10,
            'c' => 50,
            _ => 0
        };

        if (points > 0)
        {
            _tiles[position.Row][position.Column] = ' ';
            DotsLeft--;
        }

        return points;
    }
}
