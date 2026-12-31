<?php

declare(strict_types=1);

namespace App\Message;

final readonly class EngraveTrophies
{
    public function __construct(public int $playerId) {}
}
