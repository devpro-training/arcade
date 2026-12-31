<?php

declare(strict_types=1);

namespace App\Tests;

use Arcade\ScoreTable;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RoundFormTest extends WebTestCase
{
    public function testAFinishedRoundIsKept(): void
    {
        $client = self::createClient();
        $client->request('GET', '/play?maze=twins&moves=DD');

        $client->submitForm('Send', ['round_entry[player]' => 'ada']);

        self::assertResponseRedirects('/scores', 303);
        $score = self::getContainer()->get(ScoreTable::class)->best(1)[0];
        self::assertSame(['ada', 'twins', 20], [$score->player, $score->maze, $score->points]);
    }

    #[TestWith(['', 'DD', 'Write a name.'], 'no name')]
    #[TestWith(['a name that never ends', 'DD', 'The name has 20 characters or less.'], 'a long name')]
    #[TestWith(['ada', '', 'Write the moves.'], 'no move')]
    #[TestWith(['ada', 'JUMP', 'The moves are the letters U, D, L and R.'], 'an unknown move')]
    public function testAnEntryThatBreaksARuleIsRefused(string $player, string $moves, string $message): void
    {
        $client = self::createClient();
        $client->request('GET', '/play?maze=twins');

        $client->submitForm('Send', ['round_entry[player]' => $player, 'round_entry[moves]' => $moves]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('form ul', $message);
        self::assertSame([], self::getContainer()->get(ScoreTable::class)->best(1));
    }
}
