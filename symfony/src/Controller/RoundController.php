<?php

declare(strict_types=1);

namespace App\Controller;

use App\Cabinet;
use App\Entity\Player;
use App\Form\RoundEntry;
use App\Form\RoundEntryType;
use App\Message\EngraveTrophies;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RoundController extends AbstractController
{
    #[Route('/play', name: 'play', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_PLAYER')]
    public function play(
        Request $request,
        Cabinet $cabinet,
        MessageBusInterface $bus,
        #[CurrentUser] Player $player,
        #[MapQueryParameter] string $maze = '',
        #[MapQueryParameter] string $moves = '',
    ): Response {
        $form = $this->createForm(RoundEntryType::class, new RoundEntry($maze, $moves));
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entry = $form->getData();
            $round = $cabinet->play($player->name, $entry->maze, $entry->moves);
            $bus->dispatch(new EngraveTrophies($player->id));
            $this->addFlash('notice', "{$round->score} points for {$player->name}.");

            return $this->redirectToRoute('scores', status: Response::HTTP_SEE_OTHER);
        }

        return $this->render('round/send.html.twig', ['form' => $form]);
    }
}
