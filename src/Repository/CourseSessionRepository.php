<?php

namespace App\Repository;

use App\Entity\CourseSession;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<CourseSession>
 */
class CourseSessionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CourseSession::class);
    }

    /** @return list<CourseSession> */
    public function upcoming(int $limit = 4): array
    {
        return $this->createQueryBuilder('s')->addSelect('c')->join('s.course', 'c')
            ->where('s.startAt > :now')->andWhere('c.isPublished = true')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('s.startAt', 'ASC')->setMaxResults($limit)
            ->getQuery()->getResult();
    }
}
