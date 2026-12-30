<?php

declare(strict_types=1);

use Arcade\Direction;
use Arcade\Outcome;

use function Arcade\field;
use function Arcade\isOurForm;
use function Arcade\openSession;
use function Arcade\play;
use function Arcade\redirect;
use function Arcade\show;

require __DIR__ . '/../src/arcade.php';

$maze = (require __DIR__ . '/../mazes.php')['first'];

openSession();

$name = $_SESSION['name'] ?? '';
$moves = $_SESSION['moves'] ?? '';
$round = play($maze, $moves);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isOurForm()) {
    http_response_code(403);
    show('refused');
    exit;
}

switch ("{$_SERVER['REQUEST_METHOD']} {$path}") {
    case 'GET /':
        show($name === '' ? 'welcome' : 'maze', ['name' => $name, 'round' => $round]);
        break;

    case 'POST /name':
        // changes the key of the session, so that a key known before the sign-in opens nothing
        session_regenerate_id(delete_old_session: true);
        $_SESSION['name'] = mb_substr(field('name'), 0, 100);
        $_SESSION['moves'] = '';
        redirect('/');

    case 'POST /moves':
        $direction = Direction::tryFrom(field('direction'));

        if ($direction !== null && $round->outcome === Outcome::Playing) {
            $_SESSION['moves'] = $moves . $direction->value;
        }

        redirect('/');

    case 'POST /again':
        $_SESSION['moves'] = '';
        redirect('/');

    case 'POST /leave':
        session_destroy();
        redirect('/');

    default:
        http_response_code(404);
        show('missing');
}
