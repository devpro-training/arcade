<?php

declare(strict_types=1);

namespace App\Tests;

use Arcade\ScoreTable;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CheatTest extends WebTestCase
{
    private const array ROUND = ['player' => 'ada', 'maze' => 'twins', 'moves' => 'DD', '_token' => 'csrf-token'];

    public function testARoundThatIsNotOverIsRefused(): void
    {
        $this->send(['moves' => 'D']);

        $this->assertRefused('This round is not over.');
    }

    public function testAVisitorNeverChoosesThePoints(): void
    {
        $this->send(['points' => '9999']);

        $this->assertRefused('This form should not contain extra fields.');
    }

    public function testAFormOfAnotherSiteIsRefused(): void
    {
        $this->send([], origin: 'https://free-coins.example');

        $this->assertRefused('The CSRF token is invalid.');
    }

    /** @param array<string, string> $changes */
    private function send(array $changes, string $origin = 'http://localhost'): void
    {
        self::createClient()->request('POST', '/play', ['round_entry' => [...self::ROUND, ...$changes]], server: ['HTTP_ORIGIN' => $origin]);
    }

    private function assertRefused(string $message): void
    {
        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('form ul', $message);
        self::assertSame([], self::getContainer()->get(ScoreTable::class)->best(1));
    }
}
