<?php

declare(strict_types=1);

namespace App\Controller;

use Arcade\ScoreTable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ScoreController extends AbstractController
{
    #[Route('/scores', name: 'scores', methods: ['GET'])]
    public function best(ScoreTable $scores): Response
    {
        return $this->render('score/best.html.twig', ['scores' => $scores->best(10)]);
    }
}
