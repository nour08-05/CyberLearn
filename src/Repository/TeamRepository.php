<?php

namespace App\Repository;

use App\Entity\Team;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Team>
 */
class TeamRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Team::class);
    }

    /** @return list<array{team: Team, score: int, members: int}> */
    public function leaderboard(int $limit = 50): array
    {
        $rows = $this->createQueryBuilder('t')
            ->select('t AS team', 'COALESCE(SUM(u.score), 0) AS score', 'COUNT(u.id) AS members')
            ->leftJoin('t.members', 'u')
            ->groupBy('t.id')->orderBy('score', 'DESC')->addOrderBy('t.createdAt', 'ASC')
            ->setMaxResults($limit)->getQuery()->getResult();

        return array_map(fn ($r) => ['team' => $r['team'], 'score' => (int) $r['score'], 'members' => (int) $r['members']], $rows);
    }
}
