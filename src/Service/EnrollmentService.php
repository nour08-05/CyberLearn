<?php

namespace App\Service;

use App\Entity\CourseSession;
use App\Entity\Enrollment;
use App\Entity\User;
use App\Enum\EnrollmentStatus;
use App\Repository\EnrollmentRepository;
use Doctrine\ORM\EntityManagerInterface;

/** Règles de réservation : une place par cours, capacité, liste d'attente, annulation. */
final class EnrollmentService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly EnrollmentRepository $enrollments,
    ) {
    }

    /** @throws \DomainException si la réservation est refusée */
    public function book(User $user, CourseSession $session): Enrollment
    {
        if ($session->isPast()) {
            throw new \DomainException('Cette session a déjà commencé.');
        }
        if (!$session->getCourse()?->isPublished()) {
            throw new \DomainException("Ce cours n'est pas disponible.");
        }
        if ($this->enrollments->findActiveForCourse($user, $session->getCourse())) {
            throw new \DomainException('Vous avez déjà une réservation pour ce cours.');
        }

        $enrollment = $this->enrollments->findOneBy(['user' => $user, 'session' => $session]) ?? (new Enrollment())->setUser($user)->setSession($session);
        $enrollment->setStatus($session->isFull() ? EnrollmentStatus::WAITING_LIST : EnrollmentStatus::CONFIRMED)
            ->setCancelledAt(null)
            ->setCreatedAt(new \DateTimeImmutable());

        $session->getEnrollments()->add($enrollment);
        $this->em->persist($enrollment);
        $this->em->flush();

        return $enrollment;
    }

    public function cancel(Enrollment $enrollment, bool $force = false): ?Enrollment
    {
        if (!$force && !$enrollment->isCancellable()) {
            throw new \DomainException("L'annulation n'est plus possible (moins de 24 h avant la session).");
        }

        $wasConfirmed = EnrollmentStatus::CONFIRMED === $enrollment->getStatus();
        $enrollment->setStatus(EnrollmentStatus::CANCELLED)->setCancelledAt(new \DateTimeImmutable());

        $promoted = null;
        if ($wasConfirmed) {
            // la première personne de la liste d'attente récupère la place
            $promoted = $this->enrollments->findFirstWaiting($enrollment->getSession());
            $promoted?->setStatus(EnrollmentStatus::CONFIRMED);
        }
        $this->em->flush();

        return $promoted;
    }
}
