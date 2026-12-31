<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\Score;
use PHPUnit\Framework\TestCase;

final class ScoreTest extends TestCase
{
    public function testAScoreKnowsItsAge(): void
    {
        $score = new Score('ada', 'twins', 20, 'DD', '2026-12-24 18:00:00');

        self::assertSame(7, $score->daysAgo(new \DateTimeImmutable('2026-12-31 18:00:00 UTC')));
    }

    public function testAnOldScoreHasNoAge(): void
    {
        self::assertNull(new Score('linus', 'twins', 20, 'DD')->daysAgo(new \DateTimeImmutable()));
    }
}
