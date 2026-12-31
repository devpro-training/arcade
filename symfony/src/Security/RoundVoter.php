<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\PlayedRound;
use App\Entity\Player;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<string, PlayedRound> */
final class RoundVoter extends Voter
{
    public const string DELETE = 'ROUND_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::DELETE && $subject instanceof PlayedRound;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $player = $token->getUser();

        return $player instanceof Player && $player->id === $subject->player->id;
    }
}
