<?php

declare(strict_types=1);

use Arcade\DatabaseScores;
use Arcade\ForeignForm;
use Arcade\MazeLibrary;
use Arcade\OnePerPlayer;
use Arcade\Pages;
use Arcade\Players;
use Arcade\VisitorMistake;
use Monolog\Formatter\JsonFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

use function Arcade\isOurForm;
use function Arcade\openSession;
use function Arcade\show;

require __DIR__ . '/../vendor/autoload.php';

$mazes = new MazeLibrary(require __DIR__ . '/../mazes.php');
$output = new StreamHandler(getenv('ARCADE_LOG') ?: 'php://stderr')->setFormatter(new JsonFormatter());
$log = new Logger('arcade', [$output]);

openSession();

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    $database = require __DIR__ . '/../database.php';
    $scores = new DatabaseScores($database);
    $pages = new Pages($mazes, new OnePerPlayer($scores), $scores, new Players($database), $log);

    if ($method === 'POST' && !isOurForm()) {
        throw new ForeignForm('This form does not come from the arcade');
    }

    $pages->answer("{$method} {$path}");
} catch (VisitorMistake $mistake) {
    http_response_code($mistake->status);
    show('mistake', ['message' => $mistake->getMessage()]);
} catch (Throwable $error) {
    // keeps the details for the team, because they show a stranger how the arcade is made
    $log->error('The arcade has a problem', ['exception' => $error]);
    http_response_code(500);
    show('mistake', ['message' => 'The arcade has a problem']);
}
