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

    private function ask(string $address): string
    {
        curl_setopt($this->browser, CURLOPT_URL, $this->arcade . $address);
        $this->page = (string) curl_exec($this->browser);
        $this->status = curl_getinfo($this->browser, CURLINFO_RESPONSE_CODE);

        return $this->page;
    }
}

$address = '127.0.0.1:8090';
$server = proc_open([PHP_BINARY, '-S', $address, '-t', __DIR__ . '/public'], [2 => ['file', '/dev/null', 'w']], $pipes);

// waits for the server, which needs some milliseconds to listen
while (!$line = @stream_socket_client("tcp://{$address}")) {
    usleep(10_000);
}
fclose($line);

$tests = [
    'each visitor has a round' => function (Visitor $ada, Visitor $linus): bool {
        $ada->send('/name', ['name' => 'ada']);
        $linus->send('/name', ['name' => 'linus']);
        $ada->send('/moves', ['direction' => 'R']);

        return str_contains($ada->open('/'), 'ada: 20 points') && str_contains($linus->open('/'), 'linus: 10 points');
    },
    'a direction that does not exist changes nothing' => function (Visitor $ada): bool {
        $ada->send('/name', ['name' => 'ada']);

        return str_contains($ada->send('/moves', ['direction' => 'X']), 'ada: 10 points');
    },
    'a name is a text, and never a script' => function (Visitor $ghost): bool {
        return !str_contains($ghost->send('/name', ['name' => '<script>boo()</script>']), '<script>');
    },
    'a form of another site is refused' => function (Visitor $ada): bool {
        $ada->send('/name', ['name' => 'ada']);
        $ada->send('/moves', ['direction' => 'R']);
        $ada->send('/again', ['token' => '']);

        return $ada->status === 403 && str_contains($ada->open('/'), 'ada: 20 points');
    },
];

$failures = 0;

foreach ($tests as $name => $test) {
    $passed = $test(new Visitor($address), new Visitor($address));
    $failures += $passed ? 0 : 1;

    echo $passed ? '✓' : '✗', " {$name}\n";
}

proc_terminate($server);

echo count($tests) - $failures, " passed, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);
