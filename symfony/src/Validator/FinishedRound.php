<?php

declare(strict_types=1);

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class FinishedRound extends Constraint
{
    public string $message = 'This round is not over.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
