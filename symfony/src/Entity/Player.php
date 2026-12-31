<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Player
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private(set) ?int $id = null;

    /** @var Collection<int, PlayedRound> */
    #[ORM\OneToMany(targetEntity: PlayedRound::class, mappedBy: 'player')]
    #[ORM\OrderBy(['id' => 'DESC'])]
    private(set) Collection $rounds;

    public function __construct(
        #[ORM\Column(length: 20, unique: true)]
        private(set) string $name,
    ) {
        $this->rounds = new ArrayCollection();
    }
}
