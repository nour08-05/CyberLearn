<?php

namespace App\Repository;

use App\Entity\HintUnlock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Challenge;
use App\Entity\User;


/**
 * @extends ServiceEntityRepository<HintUnlock>
 */
class HintUnlockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HintUnlock::class);
    }

    public function sumCostFor(User $user, Challenge $challenge): int
    {
        return (int) $this->createQueryBuilder('hu')->select('COALESCE(SUM(h.cost), 0)')
            ->join('hu.hint', 'h')
            ->where('hu.user = :u')->andWhere('h.challenge = :c')
            ->setParameter('u', $user)->setParameter('c', $challenge)
            ->getQuery()->getSingleScalarResult();
    }

    /** @return list<int> */
    public function unlockedHintIds(User $user, Challenge $challenge): array
    {
        $rows = $this->createQueryBuilder('hu')->select('IDENTITY(hu.hint) AS id')
            ->join('hu.hint', 'h')
            ->where('hu.user = :u')->andWhere('h.challenge = :c')
            ->setParameter('u', $user)->setParameter('c', $challenge)
            ->getQuery()->getScalarResult();

        return array_map(fn ($r) => (int) $r['id'], $rows);
    }
}
