<?php

declare(strict_types=1);

namespace Arcade;

final class UnknownPage extends \OutOfBoundsException implements VisitorMistake
{
    public int $status = 404;
}
