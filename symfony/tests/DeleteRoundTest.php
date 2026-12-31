<?php

declare(strict_types=1);

namespace App\Tests;

use App\Cabinet;
use App\Repository\PlayedRoundRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DeleteRoundTest extends WebTestCase
{
    use SignedInTrait;

    public function testAPlayerDeletesARoundOfTheirOwn(): void
    {
        $this->deleteARoundOf('ada', as: 'ada');

        self::assertResponseRedirects('/players/ada', 303);
        self::assertSame(0, self::getContainer()->get(PlayedRoundRepository::class)->count());
    }

    public function testTheRoundOfAnotherPlayerStays(): void
    {
        $this->deleteARoundOf('grace', as: 'ada');

        self::assertResponseStatusCodeSame(403);
        self::assertSame(1, self::getContainer()->get(PlayedRoundRepository::class)->count());
    }

    private function deleteARoundOf(string $player, string $as): void
    {
        $client = self::signedInAs($as);
        self::getContainer()->get(Cabinet::class)->play($player, 'twins', 'DD');
        $id = self::getContainer()->get(PlayedRoundRepository::class)->findOneBy([])->id;

        $client->request('POST', "/rounds/{$id}/delete", ['_token' => 'csrf-token'], server: ['HTTP_ORIGIN' => 'http://localhost']);
    }
}
