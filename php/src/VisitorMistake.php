<?php

declare(strict_types=1);

namespace Arcade;

/** Marks the errors that a visitor can correct, so their message is for this visitor. */
interface VisitorMistake extends \Throwable
{
    /** Holds the code of the answer, such as 404. */
    public int $status { get; }
}
