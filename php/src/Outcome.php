<?php

declare(strict_types=1);

namespace Arcade;

enum Outcome
{
    case Playing;
    case Cleared;
    case Caught;
}
