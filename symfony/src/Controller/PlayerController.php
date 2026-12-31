<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Player;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlayerController extends AbstractController
{
    #[Route('/players/{name:player}', name: 'player', methods: ['GET'])]
    public function show(Player $player): Response
    {
        return $this->render('player/show.html.twig', ['player' => $player]);
    }
}
