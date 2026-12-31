<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Player;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

trait SignedInTrait
{
    private static function signedInAs(string $name): KernelBrowser
    {
        $client = self::createClient();
        $manager = self::getContainer()->get(EntityManagerInterface::class);
        $player = $manager->getRepository(Player::class)->findOneBy(['name' => $name]) ?? new Player($name);
        $manager->persist($player);
        $manager->flush();

        return $client->loginUser($player);
    }
}
