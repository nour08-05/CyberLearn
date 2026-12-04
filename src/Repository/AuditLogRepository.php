<?php

namespace App\Repository;

use App\Entity\AuditLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<AuditLog>
 */
class AuditLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AuditLog::class);
    }

    /** @return list<AuditLog> */
    public function search(?string $action, int $limit = 300): array
    {
        $qb = $this->createQueryBuilder('a')->leftJoin('a.actor', 'u')->addSelect('u')
            ->orderBy('a.createdAt', 'DESC')->setMaxResults($limit);
        if ($action) {
            $qb->where('a.action = :a')->setParameter('a', $action);
        }

        return $qb->getQuery()->getResult();
    }

    /** @return list<string> */
    public function distinctActions(): array
    {
        return array_column($this->createQueryBuilder('a')->select('DISTINCT a.action')->orderBy('a.action')->getQuery()->getScalarResult(), 'action');
    }
}
