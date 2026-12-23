<?php

namespace App\Service;

use App\Entity\Challenge;
use App\Entity\Hint;
use App\Entity\HintUnlock;
use App\Entity\Submission;
use App\Entity\User;
use App\Enum\EnrollmentStatus;
use App\Repository\EnrollmentRepository;
use App\Repository\HintUnlockRepository;
use App\Repository\SubmissionRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Cœur du jeu : vérification des flags, calcul des points, indices, progression et badges.
 */
final class ChallengeSolver
{
    public const FIRST_BLOOD_BONUS = 0.10;
    public const MIN_RATIO = 0.10;

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly FlagHasher $hasher,
        private readonly SubmissionRepository $submissions,
        private readonly HintUnlockRepository $hintUnlocks,
        private readonly EnrollmentRepository $enrollments,
        private readonly BadgeAwarder $badgeAwarder,
    ) {
    }

    public function hasSolved(User $user, Challenge $challenge): bool
    {
        return null !== $this->submissions->findSolve($user, $challenge);
    }

    /** Points que l'utilisateur gagnerait maintenant (après indices) */
    public function potentialPoints(User $user, Challenge $challenge): int
    {
        $spent = $this->hintUnlocks->sumCostFor($user, $challenge);

        return max((int) ceil($challenge->getPoints() * self::MIN_RATIO), $challenge->getPoints() - $spent);
    }

    /**
     * @return array{correct: bool, alreadySolved: bool, points: int, firstBlood: bool, badges: list<\App\Entity\Badge>}
     */
    public function submit(User $user, Challenge $challenge, string $flag, ?string $ip): array
    {
        $alreadySolved = $this->hasSolved($user, $challenge);
        $correct = $this->hasher->verify($flag, (string) $challenge->getFlagHash());

        $result = ['correct' => $correct, 'alreadySolved' => $alreadySolved, 'points' => 0, 'firstBlood' => false, 'badges' => []];

        $this->em->wrapInTransaction(function () use ($user, $challenge, $flag, $ip, $correct, $alreadySolved, &$result) {
            $submission = (new Submission())
                ->setUser($user)
                ->setChallenge($challenge)
                ->setSubmittedHash($this->hasher->hash($flag))
                ->setIpHash($this->hasher->hashIp($ip))
                ->setIsCorrect($correct);
            $this->em->persist($submission);

            // réponse déjà invalidée par un admin : aucun point
            $banned = $this->submissions->count(['user' => $user, 'challenge' => $challenge, 'isInvalidated' => true]) > 0;
            $result['invalidated'] = $banned;
            if (!$correct || $alreadySolved || $banned) {
                return;
            }

            $points = $this->potentialPoints($user, $challenge);
            if (0 === $challenge->getSolveCount()) {
                $points += (int) round($challenge->getPoints() * self::FIRST_BLOOD_BONUS);
                $submission->setIsFirstBlood(true);
                $result['firstBlood'] = true;
            }

            $submission->setPointsAwarded($points);
            $challenge->incrementSolveCount();
            $user->addScore($points)->setLastSolveAt(new \DateTimeImmutable());
            $result['points'] = $points;

            $this->em->flush();
            $this->updateCourseProgress($user, $challenge);
            $result['badges'] = $this->badgeAwarder->check($user);
        });

        return $result;
    }

    public function unlockHint(User $user, Hint $hint): bool
    {
        if ($this->hintUnlocks->findOneBy(['user' => $user, 'hint' => $hint])) {
            return false;
        }
        $this->em->persist(new HintUnlock($user, $hint));
        $this->em->flush();

        return true;
    }

    /** Progression = défis du cours résolus / défis publiés du cours */
    public function updateCourseProgress(User $user, Challenge $challenge): void
    {
        $course = $challenge->getCourse();
        if (!$course) {
            return;
        }
        $enrollment = $this->enrollments->findActiveForCourse($user, $course);
        if (!$enrollment || EnrollmentStatus::WAITING_LIST === $enrollment->getStatus()) {
            return;
        }

        $published = $course->getChallenges()->filter(fn (Challenge $c) => $c->isPublished());
        $total = $published->count();
        if (0 === $total) {
            return;
        }
        $solved = 0;
        foreach ($published as $c) {
            $solved += $this->hasSolved($user, $c) ? 1 : 0;
        }
        $enrollment->setProgress((int) round(100 * $solved / $total));
        if (100 === $enrollment->getProgress()) {
            $enrollment->setStatus(EnrollmentStatus::COMPLETED);
        }
        $this->em->flush();
    }
}