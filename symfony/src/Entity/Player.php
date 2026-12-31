<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity]
class Player implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private(set) ?int $id = null;

    /** @var Collection<int, PlayedRound> */
    #[ORM\OneToMany(targetEntity: PlayedRound::class, mappedBy: 'player')]
    #[ORM\OrderBy(['id' => \SortDirection::Descending])]
    private(set) Collection $rounds;

    #[ORM\Column(nullable: true)]
    public ?string $passwordHash = null;

    public function __construct(
        #[ORM\Column(length: 20, unique: true)]
        private(set) string $name,
    ) {
        $this->rounds = new ArrayCollection();
    }

    public function getUserIdentifier(): string
    {
        return $this->name;
    }

    public function getPassword(): ?string
    {
        return $this->passwordHash;
    }

    public function getRoles(): array
    {
        return ['ROLE_PLAYER'];
    }

    /** Keeps the hash of the password out of the file of the session. */
    public function __serialize(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'passwordHash' => hash('crc32c', $this->passwordHash ?? '')];
    }

    public function __unserialize(array $data): void
    {
        ['id' => $this->id, 'name' => $this->name, 'passwordHash' => $this->passwordHash] = $data;
        $this->rounds = new ArrayCollection();
    }
}
