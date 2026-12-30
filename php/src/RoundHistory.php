<?php

declare(strict_types=1);

namespace Arcade;

interface RoundHistory
{
    /** @return list<Score> the newest ones first */
    public function roundsOf(string $player): array;
}
