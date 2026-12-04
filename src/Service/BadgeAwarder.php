<?php

namespace App\Service;

use App\Entity\Badge;
use App\Entity\User;
use App\Entity\UserBadge;
use App\Enum\BadgeRule;
use App\Enum\EnrollmentStatus;
use App\Repository\BadgeRepository;
use App\Repository\SubmissionRepository;
use Doctrine\ORM\EntityManagerInterface;

/** Vérifie les règles des badges et attribue ceux qui sont mérités. */
final class BadgeAwarder
{
    public function __construct(
        private readonly BadgeRepository $badges,
        private readonly SubmissionRepository $submissions,
        private readonly EntityManagerInterface $em,
    ) {
    }

    /** @return list<Badge> badges nouvellement obtenus */
    public function check(User $user): array
    {
        $owned = array_map(fn (UserBadge $ub) => $ub->getBadge()?->getId(), $user->getUserBadges()->toArray());
        $new = [];

        foreach ($this->badges->findAll() as $badge) {
            if (\in_array($badge->getId(), $owned, true) || !$this->isEarned($user, $badge)) {
                continue;
            }
            $userBadge = new UserBadge($user, $badge);
            $user->getUserBadges()->add($userBadge);
            $this->em->persist($userBadge);
            $new[] = $badge;
        }

        return $new;
    }

    private function isEarned(User $user, Badge $badge): bool
    {
        $t = $badge->getThreshold();

        return match ($badge->getRuleType()) {
            BadgeRule::FIRST_SOLVE => $this->submissions->countSolves($user) >= 1,
            BadgeRule::SOLVES_TOTAL => $this->submissions->countSolves($user) >= $t,
            BadgeRule::SOLVES_IN_CATEGORY => $badge->getCategory() && $this->submissions->countSolves($user, $badge->getCategory()) >= $t,
            BadgeRule::TOTAL_POINTS => $user->getScore() >= $t,
            BadgeRule::FIRST_BLOOD => $this->submissions->countFirstBloods($user) >= $t,
            BadgeRule::NO_HINT_SOLVES => $this->submissions->countSolvesWithoutHint($user) >= $t,
            BadgeRule::COURSE_COMPLETED => $user->getEnrollments()->filter(fn ($e) => EnrollmentStatus::COMPLETED === $e->getStatus())->count() >= $t,
        };
    }
}
