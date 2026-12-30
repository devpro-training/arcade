<?php

declare(strict_types=1);

namespace Arcade;

final class ForeignForm extends \RuntimeException implements VisitorMistake
{
    public int $status = 403;
}
