<?php

declare(strict_types=1);

namespace Arcade;

final class Player
{
    public function __construct(
        public private(set) string $name {
            set {
                $name = trim($value);

                if ($name === '' || mb_strlen($name) > 20) {
                    throw new InvalidName('A name has 1 to 20 characters');
                }

                $this->name = $name;
            }
        },
    ) {
    }
}
