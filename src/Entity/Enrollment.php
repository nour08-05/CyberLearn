<?php

namespace App\Entity;

use App\Enum\EnrollmentStatus;
use App\Repository\EnrollmentRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * La « réservation » de la consigne : un apprenant réserve une place dans une session de cours.
 */
#[ORM\Entity(repositoryClass: EnrollmentRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_enrollment_user_session', columns: ['user_id', 'session_id'])]
class Enrollment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?CourseSession $session = null;

    #[ORM\Column(length: 20, enumType: EnrollmentStatus::class)]
    private EnrollmentStatus $status = EnrollmentStatus::CONFIRMED;

    #[ORM\Column]
    private int $progress = 0;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $cancelledAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }
    public function getSession(): ?CourseSession { return $this->session; }
    public function setSession(?CourseSession $s): static { $this->session = $s; return $this; }
    public function getCourse(): ?Course { return $this->session?->getCourse(); }
    public function getStatus(): EnrollmentStatus { return $this->status; }
    public function setStatus(EnrollmentStatus $s): static { $this->status = $s; return $this; }
    public function getProgress(): int { return $this->progress; }
    public function setProgress(int $p): static { $this->progress = max(0, min(100, $p)); return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $d): static { $this->createdAt = $d; return $this; }
    public function getCancelledAt(): ?\DateTimeImmutable { return $this->cancelledAt; }
    public function setCancelledAt(?\DateTimeImmutable $d): static { $this->cancelledAt = $d; return $this; }

    /** Annulation possible jusqu'à 24 h avant le début de la session */
    public function isCancellable(): bool
    {
        if (!\in_array($this->status, [EnrollmentStatus::CONFIRMED, EnrollmentStatus::WAITING_LIST], true)) {
            return false;
        }

        return $this->session?->getStartAt() > new \DateTimeImmutable('+24 hours');
    }
}
