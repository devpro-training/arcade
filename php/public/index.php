<?php

declare(strict_types=1);

use Arcade\FileScores;
use Arcade\ForeignForm;
use Arcade\MazeLibrary;
use Arcade\OnePerPlayer;
use Arcade\Pages;
use Arcade\VisitorMistake;

use function Arcade\isOurForm;
use function Arcade\openSession;
use function Arcade\show;

require __DIR__ . '/../src/arcade.php';

$mazes = new MazeLibrary(require __DIR__ . '/../mazes.php');
$scores = new FileScores(getenv('ARCADE_SCORES') ?: __DIR__ . '/../data/scores.jsonl');
$pages = new Pages($mazes, new OnePerPlayer($scores));

openSession();

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    if ($method === 'POST' && !isOurForm()) {
        throw new ForeignForm('This form does not come from the arcade');
    }

    $pages->answer("{$method} {$path}");
} catch (VisitorMistake $mistake) {
    http_response_code($mistake->status);
    show('mistake', ['message' => $mistake->getMessage()]);
} catch (Throwable $error) {
    // keeps the details for the team, because they show a stranger how the arcade is made
    error_log((string) $error);
    http_response_code(500);
    show('mistake', ['message' => 'The arcade has a problem']);
}
