<?php

declare(strict_types=1);

namespace Arcade;

final class WeakPassword extends \DomainException implements VisitorMistake
{
    public int $status = 422;
}
