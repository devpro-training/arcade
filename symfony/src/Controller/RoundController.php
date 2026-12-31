<?php

declare(strict_types=1);

namespace App\Controller;

use App\Cabinet;
use App\Form\RoundEntry;
use App\Form\RoundEntryType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class RoundController extends AbstractController
{
    #[Route('/play', name: 'play', methods: ['GET', 'POST'])]
    public function play(
        Request $request,
        Cabinet $cabinet,
        #[MapQueryParameter] string $maze = '',
        #[MapQueryParameter] string $moves = '',
    ): Response {
        $form = $this->createForm(RoundEntryType::class, new RoundEntry(maze: $maze, moves: $moves));
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entry = $form->getData();
            $round = $cabinet->play($entry->player, $entry->maze, $entry->moves);
            $this->addFlash('notice', "{$round->score} points for {$entry->player}.");

            return $this->redirectToRoute('scores', status: Response::HTTP_SEE_OTHER);
        }

        return $this->render('round/send.html.twig', ['form' => $form]);
    }
}
