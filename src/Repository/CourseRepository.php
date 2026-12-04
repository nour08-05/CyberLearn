<?php

namespace App\Repository;

use App\Entity\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Course>
 */
class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

    /** @return list<Course> */
    public function findPublished(?string $q = null, ?string $category = null, ?string $level = null): array
    {
        $qb = $this->createQueryBuilder('c')->addSelect('cat')->join('c.category', 'cat')
            ->where('c.isPublished = true')->orderBy('c.publishedAt', 'DESC');
        if ($q) {
            $qb->andWhere('c.title LIKE :q OR c.summary LIKE :q')->setParameter('q', '%'.addcslashes($q, '%_').'%');
        }
        if ($category) {
            $qb->andWhere('cat.slug = :cat')->setParameter('cat', $category);
        }
        if ($level) {
            $qb->andWhere('c.level = :lvl')->setParameter('lvl', $level);
        }

        return $qb->getQuery()->getResult();
    }
}
