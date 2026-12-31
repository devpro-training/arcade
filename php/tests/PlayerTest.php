<?php

declare(strict_types=1);

namespace Arcade\Tests;

use Arcade\InvalidName;
use Arcade\Player;
use PHPUnit\Framework\TestCase;

final class PlayerTest extends TestCase
{
    public function testANameLosesItsSpaces(): void
    {
        self::assertSame('ada', new Player('  ada ')->name);
    }

    public function testANameHas20CharactersAtMost(): void
    {
        self::assertSame(20, mb_strlen(new Player(str_repeat('é', 20))->name));

        $this->expectException(InvalidName::class);

        $player = new Player(str_repeat('é', 21));
    }

    public function testAnEmptyNameIsRefused(): void
    {
        $this->expectException(InvalidName::class);

        $player = new Player('   ');
    }
}
