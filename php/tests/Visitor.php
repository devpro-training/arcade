<?php

declare(strict_types=1);

namespace Arcade\Tests;

/** Behaves as a browser: it keeps its cookies, and sends the token of the last page. */
final class Visitor
{
    public int $status = 0;
    private string $page = '';
    private readonly \CurlHandle $browser;

    /** @param non-empty-string $arcade */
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

    public function play(string $name, string $maze, string $moves = ''): string
    {
        $this->send('/enter', ['name' => $name, 'password' => "{$name}-password"]);
        $page = $this->send('/round', ['maze' => $maze]);

        foreach (str_split($moves) as $direction) {
            $page = $this->send('/moves', ['direction' => $direction]);
        }

        return $page;
    }

    private function ask(string $address): string
    {
        curl_setopt($this->browser, CURLOPT_URL, $this->arcade . $address);
        $this->page = (string) curl_exec($this->browser);
        $this->status = curl_getinfo($this->browser, CURLINFO_RESPONSE_CODE);

        return $this->page;
    }
}
