<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Player;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(fields: ['name'], entityClass: Player::class, message: 'This name is already taken.')]
final readonly class NewAccount
{
    public function __construct(
        #[Assert\NotBlank(message: 'Write a name.')]
        #[Assert\Length(max: 20, maxMessage: 'The name has 20 characters or less.')]
        public string $name = '',
        #[Assert\NotBlank(message: 'Write a password.')]
        #[Assert\Length(min: 15, max: 4096, minMessage: 'The password has 15 characters or more.')]
        #[\SensitiveParameter]
        public string $password = '',
    ) {}
}
