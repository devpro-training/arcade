<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\PlayedRound;
use App\Entity\Player;
use Arcade\Score;
use Arcade\ScoreTable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<PlayedRound> */
final class PlayedRoundRepository extends ServiceEntityRepository implements ScoreTable
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PlayedRound::class);
    }

    public function add(Score $score): void
    {
        $manager = $this->getEntityManager();
        $player = $manager->getRepository(Player::class)->findOneBy(['name' => $score->player]) ?? new Player($score->player);

        $manager->persist($player);
        $manager->persist(new PlayedRound(
            $player,
            $score->maze,
            $score->points,
            $score->moves,
            new \DateTimeImmutable($score->playedAt ?? 'now'),
        ));
        $manager->flush();
    }

    public function best(int $count): array
    {
        $rounds = $this->createQueryBuilder('round')
            ->addSelect('player')
            ->innerJoin('round.player', 'player')
            ->orderBy('round.points', \SortDirection::Descending)
            ->addOrderBy('round.id')
            ->setMaxResults($count)
            ->getQuery()
            ->getResult();

        return array_map($this->toScore(...), $rounds);
    }

    private function toScore(PlayedRound $round): Score
    {
        return new Score(
            $round->player->name,
            $round->maze,
            $round->points,
            $round->moves,
            $round->playedAt->format('Y-m-d H:i:s'),
        );
    }
}
