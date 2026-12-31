<?php

declare(strict_types=1);

namespace App\Tests;

use App\Cabinet;
use Arcade\ScoreTable;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

final class ScoreTest extends WebTestCase
{
    use ClockSensitiveTrait;

    public function testThePageShowsTheBestRoundOfEachPlayer(): void
    {
        self::mockTime('2026-12-31 18:00:00');
        $client = self::createClient();
        $cabinet = self::getContainer()->get(Cabinet::class);
        $cabinet->play('ada', 'first', 'RR');
        $cabinet->play('ada', 'first', 'R');
        $cabinet->play('grace', 'twins', 'D');

        $client->request('GET', '/scores');

        self::assertSelectorCount(2, 'main p');
        self::assertSelectorTextSame('main p', 'ada, 30 points in first, 31 December 2026');
    }

    public function testAnEmptyTableSaysSo(): void
    {
        self::createClient()->request('GET', '/scores');

        self::assertSelectorTextSame('main p', 'Nobody has played yet.');
    }

    public function testTheCommandKeepsTheScore(): void
    {
        $result = self::runCommand('arcade:play', ['maze' => 'twins', 'moves' => 'DD', '--player' => 'linus']);

        self::assertCommandIsSuccessful($result);
        self::assertStringContainsString('The ghost wins', $result->getOutput());
        self::assertSame('linus', self::getContainer()->get(ScoreTable::class)->best(1)[0]->player);
    }
}
