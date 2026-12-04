<?php

namespace App\Repository;

use App\Entity\Enrollment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Course;
use App\Entity\CourseSession;
use App\Entity\User;
use App\Enum\EnrollmentStatus;


/**
 * @extends ServiceEntityRepository<Enrollment>
 */
class EnrollmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Enrollment::class);
    }

    public function findActiveForCourse(User $user, Course $course): ?Enrollment
    {
        return $this->createQueryBuilder('e')
            ->join('e.session', 's')
            ->where('e.user = :user')->andWhere('s.course = :course')
            ->andWhere('e.status IN (:statuses)')
            ->setParameter('user', $user)->setParameter('course', $course)
            ->setParameter('statuses', [EnrollmentStatus::CONFIRMED->value, EnrollmentStatus::WAITING_LIST->value, EnrollmentStatus::COMPLETED->value])
            ->setMaxResults(1)->getQuery()->getOneOrNullResult();
    }

    public function findFirstWaiting(?CourseSession $session): ?Enrollment
    {
        return $this->createQueryBuilder('e')
            ->where('e.session = :s')->andWhere('e.status = :st')
            ->setParameter('s', $session)->setParameter('st', EnrollmentStatus::WAITING_LIST->value)
            ->orderBy('e.createdAt', 'ASC')->setMaxResults(1)
            ->getQuery()->getOneOrNullResult();
    }

    /** @return list<Enrollment> */
    public function search(?string $status, ?int $courseId): array
    {
        $qb = $this->createQueryBuilder('e')
            ->addSelect('u', 's', 'c')
            ->join('e.user', 'u')->join('e.session', 's')->join('s.course', 'c')
            ->orderBy('e.createdAt', 'DESC');
        if ($status && EnrollmentStatus::tryFrom($status)) {
            $qb->andWhere('e.status = :st')->setParameter('st', $status);
        }
        if ($courseId) {
            $qb->andWhere('c.id = :cid')->setParameter('cid', $courseId);
        }

        return $qb->getQuery()->getResult();
    }
}
