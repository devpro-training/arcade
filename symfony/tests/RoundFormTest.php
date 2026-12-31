<?php

declare(strict_types=1);

namespace App\Tests;

use Arcade\ScoreTable;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RoundFormTest extends WebTestCase
{
    use SignedInTrait;

    public function testAFinishedRoundIsKept(): void
    {
        $client = self::signedInAs('ada');
        $client->request('GET', '/play?maze=twins&moves=DD');

        $client->submitForm('Send');

        self::assertResponseRedirects('/scores', 303);
        $score = self::getContainer()->get(ScoreTable::class)->best(1)[0];
        self::assertSame(['ada', 'twins', 20], [$score->player, $score->maze, $score->points]);
    }

    #[TestWith(['', 'Write the moves.'], 'no move')]
    #[TestWith(['JUMP', 'The moves are the letters U, D, L and R.'], 'an unknown move')]
    public function testAnEntryThatBreaksARuleIsRefused(string $moves, string $message): void
    {
        $client = self::signedInAs('ada');
        $client->request('GET', '/play?maze=twins');

        $client->submitForm('Send', ['round_entry[moves]' => $moves]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('form ul', $message);
        self::assertSame([], self::getContainer()->get(ScoreTable::class)->best(1));
    }
}
