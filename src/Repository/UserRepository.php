<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /** @return list<User> */
    public function leaderboard(int $limit = 50): array
    {
        return $this->createQueryBuilder('u')->leftJoin('u.team', 't')->addSelect('t')
            ->where('u.isBlocked = false')
            ->andWhere('u.roles NOT LIKE :admin')->setParameter('admin', '%ROLE_ADMIN%')
            ->orderBy('u.score', 'DESC')->addOrderBy('u.lastSolveAt', 'ASC')->addOrderBy('u.id', 'ASC')
            ->setMaxResults($limit)->getQuery()->getResult();
    }

    public function rankOf(User $user): int
    {
        return 1 + (int) $this->createQueryBuilder('u')->select('COUNT(u.id)')
            ->where('u.isBlocked = false')
            ->andWhere('u.roles NOT LIKE :admin')->setParameter('admin', '%ROLE_ADMIN%')
            ->andWhere('u.score > :s')->setParameter('s', $user->getScore())
            ->getQuery()->getSingleScalarResult();
    }

    /** @return list<User> */
    public function search(?string $q): array
    {
        $qb = $this->createQueryBuilder('u')->orderBy('u.createdAt', 'DESC');
        if ($q) {
            $qb->where('u.pseudo LIKE :q OR u.email LIKE :q')->setParameter('q', '%'.addcslashes($q, '%_').'%');
        }

        return $qb->getQuery()->getResult();
    }
}
