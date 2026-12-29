namespace Arcade.Game;

public class Round
{
    private readonly Maze _maze = new();

    public Outcome Play(string moves)
    {
        var position = _maze.Start;
        var score = _maze.Eat(position);

        foreach (var key in moves)
        {
            if (Read(key) is not { } direction)
            {
                continue;
            }

            var next = position.Next(direction);

            switch (_maze.Look(next))
            {
                case '#':
                    continue;
                case 'G':
                    return new Caught(score, next);
            }

            position = next;
            score += _maze.Eat(position);

            if (_maze.DotsLeft == 0)
            {
                return new Cleared(score);
            }
        }

        return new Stopped(score, _maze.DotsLeft);
    }

    private static Direction? Read(char key) => char.ToUpperInvariant(key) switch
    {
        'U' => Direction.Up,
        'D' => Direction.Down,
        'L' => Direction.Left,
        'R' => Direction.Right,
        _ => null
    };
}
