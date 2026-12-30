<?php

declare(strict_types=1);

namespace Arcade;

use Psr\Log\LoggerInterface;

final class Pages
{
    public function __construct(
        private readonly MazeLibrary $mazes,
        private readonly ScoreTable $scores,
        private readonly LoggerInterface $log,
    ) {
    }

    public function answer(string $request): void
    {
        match ($request) {
            'GET /' => $this->showRound(),
            'POST /round' => $this->startRound(new Player(field('name')), $this->mazes->find(field('maze'))),
            'POST /moves' => $this->move(Direction::tryFrom(field('direction'))),
            'POST /leave' => $this->leave(),
            default => throw new UnknownPage('There is no page here'),
        };
    }

    private function showRound(): void
    {
        $best = $this->scores->best(5);

        if (isset($_SESSION['player'])) {
            show('maze', ['name' => $_SESSION['player'], 'maze' => $_SESSION['maze'], 'round' => $this->round(), 'best' => $best]);
        } else {
            show('welcome', ['mazes' => $this->mazes->names, 'best' => $best]);
        }
    }

    private function startRound(Player $player, Maze $maze): never
    {
        // changes the key of the session, so that a key known before the sign-in opens nothing
        session_regenerate_id(delete_old_session: true);
        $_SESSION['player'] = $player->name;
        $_SESSION['maze'] = $maze->name;
        $_SESSION['moves'] = '';
        redirect('/');
    }

    private function move(?Direction $direction): never
    {
        if ($direction !== null && isset($_SESSION['player']) && $this->round()->outcome === Outcome::Playing) {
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
