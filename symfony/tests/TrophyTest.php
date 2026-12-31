<?php

declare(strict_types=1);

namespace App\Tests;

use App\Cabinet;
use App\Message\EngraveTrophies;
use App\MessageHandler\EngraveTrophiesHandler;
use App\Repository\PlayedRoundRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

final class TrophyTest extends WebTestCase
{
    use ClockSensitiveTrait;
    use SignedInTrait;

    public function testThePageLeavesTheWorkInTheQueue(): void
    {
        $client = self::signedInAs('ada');
        $client->request('GET', '/play?maze=twins&moves=DD');

        $client->submitForm('Send');

        self::assertCount(1, self::getContainer()->get('messenger.transport.async')->getSent());
        self::assertNull(self::getContainer()->get(PlayedRoundRepository::class)->findOneBy([])->trophyAt);
    }

    public function testTheHandlerEngravesEachRoundOnce(): void
    {
        $clock = self::mockTime('2026-12-31 18:00:00');
        self::getContainer()->get(Cabinet::class)->play('ada', 'twins', 'DD');
        $round = self::getContainer()->get(PlayedRoundRepository::class)->findOneBy([]);
        $engrave = self::getContainer()->get(EngraveTrophiesHandler::class);

        $engrave(new EngraveTrophies($round->player->id));
        $engrave(new EngraveTrophies($round->player->id));

        self::assertSame('18:00:03', $round->trophyAt->format('H:i:s'));
        self::assertSame('18:00:03', $clock->now()->format('H:i:s'));
    }
}
