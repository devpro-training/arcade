<?php

declare(strict_types=1);

namespace App\Validator;

use App\Form\RoundEntry;
use Arcade\MazeLibrary;
use Arcade\Outcome;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

use function Arcade\play;

final class FinishedRoundValidator extends ConstraintValidator
{
    public function __construct(private readonly MazeLibrary $mazes) {}

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof FinishedRound) {
            throw new UnexpectedTypeException($constraint, FinishedRound::class);
        }

        if (!$value instanceof RoundEntry) {
            throw new UnexpectedValueException($value, RoundEntry::class);
        }

        // leaves an empty field to its own rule, which has its own message
        if ($value->maze === '' || $value->moves === '') {
            return;
        }

        if (play($this->mazes->find($value->maze), $value->moves)->outcome === Outcome::Playing) {
            $this->context->buildViolation($constraint->message)->atPath('moves')->addViolation();
        }
    }
}
