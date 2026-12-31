<?php

declare(strict_types=1);

namespace App\Tests;

use App\Cabinet;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AccountTest extends WebTestCase
{
    private const string PASSWORD = 'a ghost ate my cherry';

    public function testANewPlayerGoesBackToTheRound(): void
    {
        $client = self::createClient();
        $client->request('GET', '/play?maze=twins&moves=DD');
        self::assertResponseRedirects('/sign-in');

        $this->register($client, 'ada', self::PASSWORD);

        self::assertResponseRedirects('http://localhost/play?maze=twins&moves=DD');
    }

    #[TestWith(['ada', 'cherry', 'The password has 15 characters or more.'])]
    #[TestWith(['linus', self::PASSWORD, 'This name is already taken.'])]
    public function testAnAccountThatBreaksARuleIsRefused(string $name, string $password, string $message): void
    {
        $client = self::createClient();
        self::getContainer()->get(Cabinet::class)->play('linus', 'twins', 'DD');

        $this->register($client, $name, $password);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('form ul', $message);
    }

    public function testTheSixthAttemptIsRefusedWithTheRightPassword(): void
    {
        $client = self::createClient();
        // forgets the attempts of the last run, because the cache keeps them for a minute
        self::getContainer()->get('cache.rate_limiter')->clear();
        $this->register($client, 'ada', self::PASSWORD);
        $client->getCookieJar()->clear();

        foreach (range(1, 5) as $attempt) {
            $this->signIn($client, 'cherry');
            self::assertSelectorTextContains('form ul', 'Invalid credentials.');
        }

        $this->signIn($client, self::PASSWORD);

        self::assertSelectorTextContains('form ul', 'Too many failed login attempts');
    }

    private function register(KernelBrowser $client, string $name, string $password): void
    {
        $client->request('GET', '/register');
        $client->submitForm('Create', ['new_account[name]' => $name, 'new_account[password]' => $password]);
    }

    private function signIn(KernelBrowser $client, string $password): void
    {
        $client->request('GET', '/sign-in');
        $client->submitForm('Sign in', ['_username' => 'ada', '_password' => $password]);
        $client->followRedirect();
    }
}
