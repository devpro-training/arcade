<?php

declare(strict_types=1);

namespace App\Tests;

use App\Cabinet;
use App\Entity\Player;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PlayerTest extends WebTestCase
{
    public function testAPlayerHasOneRowAndManyRounds(): void
    {
        $client = $this->visitorAfterRoundsOf('ada', 'ada', 'grace');

        $client->request('GET', '/players/ada');

        self::assertSelectorTextSame('h2', 'ada: 2 rounds');
        self::assertSame(2, self::getContainer()->get(EntityManagerInterface::class)->getRepository(Player::class)->count());
    }

    public function testAnUnknownPlayerIsNotFound(): void
    {
        self::createClient()->request('GET', '/players/nobody');

        self::assertResponseStatusCodeSame(404);
    }

    public function testTheBestPlayersNeedOneQuery(): void
    {
        $client = $this->visitorAfterRoundsOf('ada', 'grace', 'linus');
        $client->enableProfiler();

        $client->request('GET', '/scores');

        self::assertSelectorCount(3, 'main p');
        self::assertSame(1, $client->getProfile()->getCollector('db')->getQueryCount());
    }

    private function visitorAfterRoundsOf(string ...$players): KernelBrowser
    {
        foreach ($players as $player) {
            self::getContainer()->get(Cabinet::class)->play($player, 'twins', 'DD');
        }

        // starts the visit with an empty memory, because Doctrine still holds the objects of the rounds
        self::ensureKernelShutdown();

        return self::createClient();
    }
}
