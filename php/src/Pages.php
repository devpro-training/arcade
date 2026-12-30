<?php

declare(strict_types=1);

namespace Arcade;

use Psr\Log\LoggerInterface;

final class Pages
{
    public function __construct(
        private readonly MazeLibrary $mazes,
        private readonly ScoreTable $scores,
        private readonly RoundHistory $history,
        private readonly Players $players,
        private readonly LoggerInterface $log,
    ) {
    }

    public function answer(string $request): void
    {
        match ($request) {
            'GET /' => $this->showRound(),
            'GET /rounds' => $this->showHistory($_GET['player'] ?? ''),
            'POST /enter' => $this->enter(new Player(field('name')), field('password')),
            'POST /round' => $this->startRound($this->mazes->find(field('maze'))),
            'POST /moves' => $this->move(Direction::tryFrom(field('direction'))),
            'POST /leave' => $this->leave(),
            default => throw new UnknownPage('There is no page here'),
        };
    }

    private function showRound(): void
    {
        $best = $this->scores->best(5);

        if (isset($_SESSION['maze'])) {
            show('maze', ['name' => $_SESSION['player'], 'maze' => $_SESSION['maze'], 'round' => $this->round(), 'best' => $best]);
        } elseif (isset($_SESSION['player'])) {
            show('choose', ['name' => $_SESSION['player'], 'mazes' => $this->mazes->names, 'best' => $best]);
        } else {
            show('welcome', ['best' => $best]);
        }
    }

    private function showHistory(mixed $player): void
    {
        // refuses the arrays that `player[]=x` creates
        $name = is_string($player) ? $player : '';
        show('rounds', ['name' => $name, 'rounds' => $this->history->roundsOf($name)]);
    }

    private function enter(Player $player, #[\SensitiveParameter] string $password): never
    {
        $this->players->enter($player, $password);

        // changes the key of the session, so that a key known before the sign-in opens nothing
        session_regenerate_id(delete_old_session: true);
        $_SESSION['player'] = $player->name;
        unset($_SESSION['maze'], $_SESSION['moves']);
        redirect('/');
    }

    private function startRound(Maze $maze): never
    {
        if (isset($_SESSION['player'])) {
            $_SESSION['maze'] = $maze->name;
            $_SESSION['moves'] = '';
        }

        redirect('/');
    }

    private function move(?Direction $direction): never
    {
        if ($direction !== null && isset($_SESSION['maze']) && $this->round()->outcome === Outcome::Playing) {
            $_SESSION['moves'] .= $direction->value;
            $this->keepScore($this->round());
        }

        redirect('/');
    }

    private function keepScore(Round $round): void
    {
        if ($round->outcome !== Outcome::Playing) {
            $this->scores->add(new Score($_SESSION['player'], $_SESSION['maze'], $round->score, $_SESSION['moves']));
            // leaves the name out, because a log lives long and many people read it
            $this->log->info('A round is over', ['maze' => $_SESSION['maze'], 'points' => $round->score]);
        }
    }

    private function leave(): never
    {
        session_destroy();
        redirect('/');
    }

    private function round(): Round
    {
        return play($this->mazes->find($_SESSION['maze']), $_SESSION['moves']);
    }
}
