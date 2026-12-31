<?php

declare(strict_types=1);

namespace App\Form;

use App\Validator\FinishedRound;
use Symfony\Component\Validator\Constraints as Assert;

#[FinishedRound]
final readonly class RoundEntry
{
    public function __construct(
        #[Assert\NotBlank(message: 'Write a name.')]
        #[Assert\Length(max: 20, maxMessage: 'The name has 20 characters or less.')]
        public string $player = '',
        #[Assert\NotBlank(message: 'Choose a maze.')]
        public string $maze = '',
        #[Assert\NotBlank(message: 'Write the moves.')]
        #[Assert\Regex('/^[UDLR]+$/D', message: 'The moves are the letters U, D, L and R.')]
        public string $moves = '',
    ) {}
}
