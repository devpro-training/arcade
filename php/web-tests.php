<?php

declare(strict_types=1);

/** Behaves as a browser: it keeps its cookies, and sends the token of the last page. */
final class Visitor
{
    public int $status = 0;
    private string $page = '';
    private readonly CurlHandle $browser;

    public function __construct(private readonly string $arcade)
    {
        $this->browser = curl_init();
        curl_setopt_array($this->browser, [
            CURLOPT_COOKIEFILE => '',
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_RETURNTRANSFER => true,
        ]);
        $this->open('/');
    }

    public function open(string $address): string
    {
        curl_setopt($this->browser, CURLOPT_HTTPGET, true);

        return $this->ask($address);
    }

    /** @param array<string, string> $fields */
    public function send(string $address, array $fields = []): string
    {
        preg_match('/name="token" value="(\w+)"/', $this->page, $found);
        curl_setopt($this->browser, CURLOPT_POSTFIELDS, http_build_query(['token' => $found[1] ?? '', ...$fields]));

        return $this->ask($address);
    }

    public function play(string $name, string $maze): string
    {
        $this->send('/enter', ['name' => $name, 'password' => "{$name}-password"]);

        return $this->send('/round', ['maze' => $maze]);
    }

    private function ask(string $address): string
    {
        curl_setopt($this->browser, CURLOPT_URL, $this->arcade . $address);
        $this->page = (string) curl_exec($this->browser);
        $this->status = curl_getinfo($this->browser, CURLINFO_RESPONSE_CODE);

        return $this->page;
    }
}

$address = '127.0.0.1:8090';
$file = tempnam(sys_get_temp_dir(), 'arcade');
$log = tempnam(sys_get_temp_dir(), 'log');
putenv("ARCADE_DATABASE=sqlite:{$file}");
putenv("ARCADE_LOG={$log}");
passthru(PHP_BINARY . ' ' . __DIR__ . '/migrate.php');

$server = proc_open(
    [PHP_BINARY, '-S', $address, '-t', __DIR__ . '/public'],
    [2 => ['file', '/dev/null', 'w']],
    $pipes,
);

// waits for the server, which needs some milliseconds to listen
while (!$line = @stream_socket_client("tcp://{$address}")) {
    usleep(10_000);
}
fclose($line);

$tests = [
    'each visitor has a round' => function (Visitor $ada, Visitor $linus): bool {
        $ada->play('ada', 'first');
        $linus->play('linus', 'first');
        $ada->send('/moves', ['direction' => 'R']);

        return str_contains($ada->open('/'), 'ada: 20 points') && str_contains($linus->open('/'), 'linus: 10 points');
    },
    'a direction that does not exist changes nothing' => function (Visitor $ada): bool {
        $ada->play('ada', 'first');

        return str_contains($ada->send('/moves', ['direction' => 'X']), 'ada: 10 points');
    },
    'a name is a text, and never a script' => function (Visitor $ghost): bool {
        return !str_contains($ghost->play('<script>x()</script>', 'first'), '<script>');
    },
    'a form of another site is refused' => function (Visitor $ada): bool {
        $ada->play('ada', 'first');
        $ada->send('/moves', ['direction' => 'R']);
        $ada->send('/leave', ['token' => '']);

        return $ada->status === 403 && str_contains($ada->open('/'), 'ada: 20 points');
    },
    'the table keeps the best score of a player' => function (Visitor $grace): bool {
        foreach (['tunnel' => 'DDRRRRD', 'twins' => 'DD'] as $maze => $moves) {
            $grace->play('grace', $maze);

            foreach (str_split($moves) as $direction) {
                $page = $grace->send('/moves', ['direction' => $direction]);
            }
        }

        return str_contains($page, 'grace</a>, 70 points in tunnel') && !str_contains($page, 'grace</a>, 20 points');
    },
    'a mistake gives a message, and no detail of the code' => function (Visitor $ada): bool {
        $page = $ada->play('ada', 'nothing');

        return $ada->status === 404 && str_contains($page, 'There is no maze nothing') && !str_contains($page, '.php');
    },
    'a name opens with its own password only' => function (Visitor $ada, Visitor $thief): bool {
        $ada->play('ada', 'first');
        $page = $thief->send('/enter', ['name' => 'ada', 'password' => 'not-the-password']);

        return $thief->status === 403 && str_contains($page, 'This name has another password');
    },
    'the history gives the rounds of a player, and no secret' => function (Visitor $ada): bool {
        $attack = "' UNION SELECT name, password_hash, 0, '', '' FROM players --";

        return str_contains($ada->open('/rounds?player=grace'), '70 points in tunnel')
            && !str_contains($ada->open('/rounds?player=' . urlencode($attack)), '$2y$');
    },
    'a problem of ours is in the log, and not in the page' => function (Visitor $ada) use ($file, $log): bool {
        // comes last, because no other test works without this table
        PDO::connect("sqlite:{$file}")->exec('DROP TABLE scores');
        $page = $ada->open('/');

        return $ada->status === 500 && !str_contains($page, '.php')
            && str_contains(file_get_contents($log), 'no such table');
    },
];

$failures = 0;

foreach ($tests as $name => $test) {
    $passed = $test(new Visitor($address), new Visitor($address));
    $failures += $passed ? 0 : 1;

    echo $passed ? '✓' : '✗', " {$name}\n";
}

proc_terminate($server);
unlink($file);
unlink($log);

echo count($tests) - $failures, " passed, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);
