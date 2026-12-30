<?php

declare(strict_types=1);

namespace Arcade;

final class WrongPassword extends \RuntimeException implements VisitorMistake
{
    public int $status = 403;
}
