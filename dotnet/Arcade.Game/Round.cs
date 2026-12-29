namespace Arcade.Game;

public class Round(Maze maze)
{
    public Outcome Play(string moves)
    {
        var position = maze.Start;
        var score = maze.Eat(position);

        foreach (var key in moves)
        {
            if (Read(key) is not { } direction)
            {
                continue;
            }

            var next = position.Next(direction);

            switch (maze.Look(next))
            {
                case '#':
                    continue;
                case 'G':
                    return new Caught(score, next);
            }

            position = next;
            score += maze.Eat(position);

            if (maze.DotsLeft == 0)
            {
                return new Cleared(score);
            }
        }

        return new Stopped(score, maze.DotsLeft);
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
