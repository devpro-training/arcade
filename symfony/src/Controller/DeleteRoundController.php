<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\PlayedRound;
use App\Security\RoundVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DeleteRoundController extends AbstractController
{
    #[Route('/rounds/{id}/delete', name: 'delete_round', methods: ['POST'])]
    #[IsGranted(RoundVoter::DELETE, 'round')]
    #[IsCsrfTokenValid('submit')]
    public function __invoke(PlayedRound $round, EntityManagerInterface $manager): Response
    {
        $manager->remove($round);
        $manager->flush();
        $this->addFlash('notice', 'The round is deleted.');

        return $this->redirectToRoute('player', ['name' => $round->player->name], Response::HTTP_SEE_OTHER);
    }
}
