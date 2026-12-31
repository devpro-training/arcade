<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PlayedRoundRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayedRoundRepository::class)]
#[ORM\Index(fields: ['points'])]
class PlayedRound
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private(set) ?int $id = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $trophyAt = null;

    public function __construct(
        #[ORM\ManyToOne(inversedBy: 'rounds')]
        #[ORM\JoinColumn(nullable: false)]
        private(set) Player $player,
        #[ORM\Column(length: 50)]
        private(set) string $maze,
        #[ORM\Column]
        private(set) int $points,
        #[ORM\Column(type: 'text')]
        private(set) string $moves,
        #[ORM\Column]
        private(set) \DateTimeImmutable $playedAt,
    ) {}
}
