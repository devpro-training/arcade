namespace Arcade.Game;

public class Maze
{
    private readonly char[][] _tiles =
    [
        "#########".ToCharArray(),
        "#...#..c#".ToCharArray(),
        "#.#.#.#.#".ToCharArray(),
        "#.#...#G#".ToCharArray(),
        "#########".ToCharArray()
    ];

    public Maze()
    {
        foreach (var row in _tiles)
        {
            foreach (var tile in row)
            {
                if (tile is '.' or 'c')
                {
                    DotsLeft++;
                }
            }
        }
    }

    public Position Start { get; } = new(1, 1);

    public int DotsLeft { get; private set; }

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
