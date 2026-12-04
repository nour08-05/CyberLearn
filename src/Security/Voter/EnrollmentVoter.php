<?php

namespace App\Security\Voter;

use App\Entity\Enrollment;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** ENROLLMENT_CANCEL : on ne peut annuler que SA propre réservation. */
final class EnrollmentVoter extends Voter
{
    public const CANCEL = 'ENROLLMENT_CANCEL';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::CANCEL === $attribute && $subject instanceof Enrollment;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        return $user instanceof User && $subject->getUser()?->getId() === $user->getId();
    }
}
