<?php

declare(strict_types=1);

namespace Arcade;

final class FileScores implements ScoreTable
{
    public function __construct(private readonly string $file)
    {
    }

    public function add(Score $score): void
    {
        // locks the file, because two players can finish in the same moment
        file_put_contents($this->file, json_encode($score) . "\n", FILE_APPEND | LOCK_EX);
    }

    public function best(int $count): array
    {
        $table = new MemoryScores();

        foreach (is_file($this->file) ? file($this->file) : [] as $line) {
            $table->add(new Score(...json_decode($line, associative: true)));
        }

        return $table->best($count);
    }
}
