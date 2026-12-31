<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MazeControllerTest extends WebTestCase
{
    public function testTheFirstPageListsTheMazes(): void
    {
        self::createClient()->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorCount(3, 'nav a');
    }

    public function testALinkIsAMove(): void
    {
        $client = self::createClient();
        $client->request('GET', '/mazes/first');

        $client->clickLink('Right');

        self::assertRouteSame('maze', ['name' => 'first', 'moves' => 'R']);
        self::assertSelectorTextContains('h2', 'first: 20 points');
    }

    public function testTheGhostEndsTheRound(): void
    {
        self::createClient()->request('GET', '/mazes/twins/DD');

        self::assertSelectorTextContains('main', 'The ghost wins');
        self::assertSelectorTextSame('nav a', 'Play again');
    }

    public function testATextOfAVisitorIsNeverAScript(): void
    {
        self::createClient()->request('GET', '/?player=<script>boo()</script>');

        self::assertSelectorNotExists('script');
        self::assertSelectorTextContains('p', 'Hello <script>boo()</script>');
    }

    #[TestWith(['/mazes/nothing'], 'an unknown maze')]
    #[TestWith(['/mazes/first/JUMP'], 'an unknown move')]
    public function testAnAddressThatMeansNothingIsNotFound(string $address): void
    {
        self::createClient()->request('GET', $address);

        self::assertResponseStatusCodeSame(404);
    }
}
