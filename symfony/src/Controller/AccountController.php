<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Player;
use App\Form\NewAccountType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class AccountController extends AbstractController
{
    #[Route('/register', name: 'register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $manager,
        Security $security,
    ): Response {
        $form = $this->createForm(NewAccountType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $account = $form->getData();
            $player = new Player($account->name);
            $player->passwordHash = $hasher->hashPassword($player, $account->password);
            $manager->persist($player);
            $manager->flush();

            // signs in as the form does, so the player goes back to the page that asked for an account
            return $security->login($player) ?? $this->redirectToRoute('mazes');
        }

        return $this->render('account/register.html.twig', ['form' => $form]);
    }

    #[Route('/sign-in', name: 'sign_in', methods: ['GET', 'POST'])]
    public function signIn(AuthenticationUtils $utils): Response
    {
        return $this->render('account/sign_in.html.twig', [
            'name' => $utils->getLastUsername(),
            'error' => $utils->getLastAuthenticationError(),
        ]);
    }
}
