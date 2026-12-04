<?php

namespace App\Security\Voter;

use App\Entity\Course;
use App\Entity\User;
use App\Enum\EnrollmentStatus;
use App\Repository\EnrollmentRepository;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * COURSE_DOWNLOAD : seul un apprenant avec une réservation confirmée (ou un admin)
 * peut télécharger le support. Protège contre l'IDOR sur les fichiers.
 */
final class CourseVoter extends Voter
{
    public const DOWNLOAD = 'COURSE_DOWNLOAD';

    public function __construct(private readonly EnrollmentRepository $enrollments)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::DOWNLOAD === $attribute && $subject instanceof Course;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }
        $e = $this->enrollments->findActiveForCourse($user, $subject);

        return $e && \in_array($e->getStatus(), [EnrollmentStatus::CONFIRMED, EnrollmentStatus::COMPLETED], true);
    }
}
