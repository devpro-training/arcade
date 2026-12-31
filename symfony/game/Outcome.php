<?php

declare(strict_types=1);

namespace Arcade;

enum Outcome
{
    case Playing;
    case Cleared;
    case Caught;

    public function message(): string
    {
        return match ($this) {
            self::Playing => 'The round goes on',
            self::Cleared => 'The maze is clear',
            self::Caught => 'The ghost wins',
        };
    }
}
