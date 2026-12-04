<?php

namespace App\Repository;

use App\Entity\Challenge;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Enum\ChallengeStatus;


/**
 * @extends ServiceEntityRepository<Challenge>
 */
class ChallengeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Challenge::class);
    }

    /** @return list<Challenge> */
    public function findPublished(?string $q = null, ?string $category = null, ?string $difficulty = null): array
    {
        $qb = $this->createQueryBuilder('c')->addSelect('cat')->join('c.category', 'cat')
            ->where('c.status = :st')->setParameter('st', ChallengeStatus::PUBLISHED->value)
            ->orderBy('cat.name', 'ASC')->addOrderBy('c.points', 'ASC');
        if ($q) {
            $qb->andWhere('c.title LIKE :q')->setParameter('q', '%'.addcslashes($q, '%_').'%');
        }
        if ($category) {
            $qb->andWhere('cat.slug = :cat')->setParameter('cat', $category);
        }
        if ($difficulty) {
            $qb->andWhere('c.difficulty = :d')->setParameter('d', $difficulty);
        }

        return $qb->getQuery()->getResult();
    }

    /** @return list<Challenge> */
    public function bySolves(string $direction = 'DESC', int $limit = 5): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.status = :st')->setParameter('st', ChallengeStatus::PUBLISHED->value)
            ->orderBy('c.solveCount', 'ASC' === $direction ? 'ASC' : 'DESC')->addOrderBy('c.id', 'ASC')
            ->setMaxResults($limit)->getQuery()->getResult();
    }
}
