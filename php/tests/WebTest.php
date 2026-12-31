<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\Database;
use PHPUnit\Framework\TestCase;

final class WebTest extends TestCase
{
    private const string ADDRESS = '127.0.0.1:8090';

    /** @var resource */
    private static $server;
    private static string $file;
    private static string $log;

    public static function setUpBeforeClass(): void
    {
        self::$file = sys_get_temp_dir() . '/' . uniqid('arcade');
        self::$log = sys_get_temp_dir() . '/' . uniqid('log');
        Database::migrate(Database::open('sqlite:' . self::$file));

        $server = proc_open(
            [PHP_BINARY, '-S', self::ADDRESS, '-t', __DIR__ . '/../public'],
            [2 => ['file', '/dev/null', 'w']],
            $pipes,
            env_vars: [...getenv(), 'ARCADE_DATABASE' => 'sqlite:' . self::$file, 'ARCADE_LOG' => self::$log],
        );
        self::assertIsResource($server);
        self::$server = $server;

        // waits for the server, which needs some milliseconds to listen
        while (!$line = @stream_socket_client('tcp://' . self::ADDRESS)) {
            usleep(10_000);
        }
        fclose($line);
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$server);
        unlink(self::$file);
        unlink(self::$log);
    }

    public function testEachVisitorHasARound(): void
    {
        $ada = new Visitor(self::ADDRESS);
        $linus = new Visitor(self::ADDRESS);

        $ada->play('ada', 'first', 'R');
        $linus->play('linus', 'first');

        self::assertStringContainsString('ada: 20 points', $ada->open('/'));
        self::assertStringContainsString('linus: 10 points', $linus->open('/'));
    }

    public function testADirectionThatDoesNotExistChangesNothing(): void
    {
        self::assertStringContainsString('ada: 10 points', new Visitor(self::ADDRESS)->play('ada', 'first', 'X'));
    }

    public function testANameIsATextAndNeverAScript(): void
    {
        $page = new Visitor(self::ADDRESS)->play('<script>x()</script>', 'first');

        self::assertStringContainsString('&lt;script&gt;', $page);
        self::assertStringNotContainsString('<script>', $page);
    }

    public function testAFormOfAnotherSiteIsRefused(): void
    {
        $ada = new Visitor(self::ADDRESS);
        $ada->play('ada', 'first', 'R');

        $ada->send('/leave', ['token' => '']);

        self::assertSame(403, $ada->status);
        self::assertStringContainsString('ada: 20 points', $ada->open('/'));
    }

    public function testTheTableKeepsTheBestScoreOfAPlayer(): void
    {
        $grace = new Visitor(self::ADDRESS);
        $grace->play('grace', 'tunnel', 'DDRRRRD');

        $page = $grace->play('grace', 'twins', 'DD');

        self::assertStringContainsString('grace</a>, 70 points in tunnel', $page);
        self::assertStringNotContainsString('grace</a>, 20 points', $page);
    }

    public function testAMistakeGivesAMessageAndNoDetailOfTheCode(): void
    {
        $ada = new Visitor(self::ADDRESS);

        $page = $ada->play('ada', 'nothing');

        self::assertSame(404, $ada->status);
        self::assertStringContainsString('There is no maze nothing', $page);
        self::assertStringNotContainsString('.php', $page);
    }

    public function testANameOpensWithItsOwnPasswordOnly(): void
    {
        new Visitor(self::ADDRESS)->play('ada', 'first');
        $thief = new Visitor(self::ADDRESS);

        $page = $thief->send('/enter', ['name' => 'ada', 'password' => 'not-the-password']);

        self::assertSame(403, $thief->status);
        self::assertStringContainsString('This name has another password', $page);
    }

    public function testTheHistoryGivesTheRoundsOfAPlayerAndNoSecret(): void
    {
        $visitor = new Visitor(self::ADDRESS);
        $visitor->play('margaret', 'twins', 'DD');
        $attack = "' UNION SELECT name, password_hash, 0, '', '' FROM players --";

        self::assertStringContainsString('20 points in twins', $visitor->open('/rounds?player=margaret'));
        self::assertStringNotContainsString('$2y$', $visitor->open('/rounds?player=' . urlencode($attack)));
    }

    public function testAProblemOfOursIsInTheLogAndNotInThePage(): void
    {
        $database = Database::open('sqlite:' . self::$file);
        $visitor = new Visitor(self::ADDRESS);

        $database->exec('ALTER TABLE scores RENAME TO lost');
        $page = $visitor->open('/');
        $database->exec('ALTER TABLE lost RENAME TO scores');

        self::assertSame(500, $visitor->status);
        self::assertStringNotContainsString('.php', $page);
        self::assertStringContainsString('no such table', (string) file_get_contents(self::$log));
    }
}
