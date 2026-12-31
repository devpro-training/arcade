<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\EngraveTrophies;
use App\Repository\PlayedRoundRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class EngraveTrophiesHandler
{
    public function __construct(
        private readonly PlayedRoundRepository $rounds,
        private readonly EntityManagerInterface $manager,
        private readonly ClockInterface $clock,
    ) {}

    public function __invoke(EngraveTrophies $message): void
    {
        // takes only the rounds with no trophy, because a message can arrive twice
        foreach ($this->rounds->findBy(['player' => $message->playerId, 'trophyAt' => null]) as $round) {
            // stands for the workshop, which is slow
            $this->clock->sleep(3);
            $round->trophyAt = $this->clock->now();
            $this->manager->flush();
        }
    }
}
