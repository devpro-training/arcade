<?php

declare(strict_types=1);

namespace App\Command;

use App\Cabinet;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'arcade:play', description: 'Plays a round and keeps its score')]
final class PlayCommand
{
    public function __construct(private readonly Cabinet $cabinet) {}

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('The name of the maze')] string $maze,
        #[Argument('The letters of the moves: U, D, L and R')] string $moves,
        #[Option('The name for the table of scores')] string $player = 'stranger',
    ): int {
        $round = $this->cabinet->play($player, $maze, $moves);
        $io->success("{$round->outcome->message()}: {$round->score} points for {$player}");

        return Command::SUCCESS;
    }
}
