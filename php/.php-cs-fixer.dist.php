<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return new Config()
    ->setRules(['@PER-CS' => true])
    ->setCacheFile(__DIR__ . '/.cache/php-cs-fixer')
    // leaves the templates out, because their lines follow the HTML
    ->setFinder(Finder::create()->in(__DIR__)->exclude(['templates', 'vendor']));
