<?php

namespace App\Repository;

use App\Entity\Submission;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Category;
use App\Entity\Challenge;
use App\Entity\HintUnlock;
use App\Entity\User;


/**
 * @extends ServiceEntityRepository<Submission>
 */
class SubmissionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Submission::class);
    }

    public function findSolve(User $user, Challenge $challenge): ?Submission
    {
        return $this->findOneBy(['user' => $user, 'challenge' => $challenge, 'isCorrect' => true, 'isInvalidated' => false]);
    }

    public function countSolves(User $user, ?Category $category = null): int
    {
        $qb = $this->createQueryBuilder('s')->select('COUNT(DISTINCT c.id)')
            ->join('s.challenge', 'c')
            ->where('s.user = :u')->andWhere('s.isCorrect = true')->andWhere('s.isInvalidated = false')
            ->setParameter('u', $user);
        if ($category) {
            $qb->andWhere('c.category = :cat')->setParameter('cat', $category);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function countFirstBloods(User $user): int
    {
        return $this->count(['user' => $user, 'isFirstBlood' => true, 'isInvalidated' => false]);
    }

    public function countSolvesWithoutHint(User $user): int
    {
        $sub = $this->getEntityManager()->createQueryBuilder()
            ->select('1')->from(HintUnlock::class, 'hu')->join('hu.hint', 'h')
            ->where('hu.user = s.user')->andWhere('h.challenge = s.challenge')->getDQL();

        return (int) $this->createQueryBuilder('s')->select('COUNT(s.id)')
            ->where('s.user = :u')->andWhere('s.isCorrect = true')->andWhere('s.isInvalidated = false')
            ->andWhere("NOT EXISTS ($sub)")
            ->setParameter('u', $user)->getQuery()->getSingleScalarResult();
    }

    /** @return list<int> */
    public function solvedChallengeIds(User $user): array
    {
        $rows = $this->createQueryBuilder('s')->select('IDENTITY(s.challenge) AS id')
            ->where('s.user = :u')->andWhere('s.isCorrect = true')->andWhere('s.isInvalidated = false')
            ->setParameter('u', $user)->getQuery()->getScalarResult();

        return array_map(fn ($r) => (int) $r['id'], $rows);
    }

    /** @return list<Submission> */
    public function recentSolves(int $limit = 8): array
    {
        return $this->createQueryBuilder('s')->addSelect('u', 'c')
            ->join('s.user', 'u')->join('s.challenge', 'c')
            ->where('s.isCorrect = true')->andWhere('s.pointsAwarded > 0')->andWhere('s.isInvalidated = false')
            ->orderBy('s.createdAt', 'DESC')->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** @return list<Submission> */
    public function search(?int $challengeId, ?string $pseudo, ?string $result): array
    {
        $qb = $this->createQueryBuilder('s')->addSelect('u', 'c')
            ->join('s.user', 'u')->join('s.challenge', 'c')
            ->orderBy('s.createdAt', 'DESC')->setMaxResults(300);
        if ($challengeId) {
            $qb->andWhere('c.id = :cid')->setParameter('cid', $challengeId);
        }
        if ($pseudo) {
            $qb->andWhere('u.pseudo LIKE :p')->setParameter('p', '%'.addcslashes($pseudo, '%_').'%');
        }
        if ('ok' === $result) {
            $qb->andWhere('s.isCorrect = true');
        } elseif ('ko' === $result) {
            $qb->andWhere('s.isCorrect = false');
        }

        return $qb->getQuery()->getResult();
    }

    /** @return array<string, int> catégorie => nombre de défis résolus */
    public function solvesByCategory(User $user): array
    {
        $rows = $this->createQueryBuilder('s')
            ->select('cat.name AS name', 'COUNT(DISTINCT c.id) AS n')
            ->join('s.challenge', 'c')->join('c.category', 'cat')
            ->where('s.user = :u')->andWhere('s.isCorrect = true')->andWhere('s.isInvalidated = false')
            ->setParameter('u', $user)->groupBy('cat.id')
            ->getQuery()->getArrayResult();

        return array_column($rows, 'n', 'name');
    }
}
