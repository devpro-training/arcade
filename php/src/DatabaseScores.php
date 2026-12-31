<?php

declare(strict_types=1);

namespace Arcade;

final class DatabaseScores implements ScoreTable, RoundHistory
{
    private const string COLUMNS = 'player, maze, points, moves, played_at AS playedAt';

    public function __construct(private readonly \PDO $database) {}

    public function add(Score $score): void
    {
        $this->database
            ->prepare('INSERT INTO scores (player, maze, points, moves, played_at) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)')
            ->execute([$score->player, $score->maze, $score->points, $score->moves]);
    }

    public function best(int $count): array
    {
        return $this->find('ORDER BY points DESC, id LIMIT ?', [$count]);
    }

    public function roundsOf(string $player): array
    {
        return $this->find('WHERE player = ? ORDER BY id DESC', [$player]);
    }

    /**
     * @param list<string|int> $values
     * @return list<Score>
     */
    private function find(string $condition, array $values): array
    {
        $question = $this->database->prepare('SELECT ' . self::COLUMNS . " FROM scores {$condition}");
        $question->execute($values);

        return array_map(fn(array $row) => new Score(...$row), array_values($question->fetchAll()));
    }
}
