<?php

declare(strict_types=1);

namespace App\Controller;

use Arcade\Direction;
use Arcade\MazeLibrary;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

use function Arcade\play;

final class MazeController extends AbstractController
{
    #[Route('/', name: 'mazes', methods: ['GET'])]
    public function list(#[MapQueryParameter] string $player = 'stranger'): Response
    {
        return $this->render('maze/list.html.twig', ['player' => $player, 'names' => $this->mazes()->names]);
    }

    #[Route('/mazes/{name}/{moves}', name: 'maze', requirements: ['moves' => '[UDLR]*'], methods: ['GET'])]
    public function show(string $name, string $moves = ''): Response
    {
        $maze = $this->mazes()->find($name);

        return $this->render('maze/show.html.twig', [
            'maze' => $maze,
            'moves' => $moves,
            'round' => play($maze, $moves),
            'directions' => Direction::cases(),
        ]);
    }

    private function mazes(): MazeLibrary
    {
        return new MazeLibrary(require __DIR__ . '/../../mazes.php');
    }
}
