<?php

namespace App\Entity;

use App\Enum\EnrollmentStatus;
use App\Enum\SessionMode;
use App\Repository\CourseSessionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CourseSessionRepository::class)]
class CourseSession
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'sessions')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Course $course = null;

    #[ORM\Column]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $startAt = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\GreaterThan(propertyPath: 'startAt', message: 'La fin doit être après le début.')]
    private ?\DateTimeImmutable $endAt = null;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 500)]
    private int $capacity = 20;

    #[ORM\Column(length: 20, enumType: SessionMode::class)]
    private SessionMode $mode = SessionMode::ONLINE;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Length(max: 150)]
    private ?string $location = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $trainer = null;

    /** @var Collection<int, Enrollment> */
    #[ORM\OneToMany(mappedBy: 'session', targetEntity: Enrollment::class, orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'ASC'])]
    private Collection $enrollments;

    public function __construct()
    {
        $this->enrollments = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getCourse(): ?Course { return $this->course; }
    public function setCourse(?Course $c): static { $this->course = $c; return $this; }
    public function getStartAt(): ?\DateTimeImmutable { return $this->startAt; }
    public function setStartAt(?\DateTimeImmutable $d): static { $this->startAt = $d; return $this; }
    public function getEndAt(): ?\DateTimeImmutable { return $this->endAt; }
    public function setEndAt(?\DateTimeImmutable $d): static { $this->endAt = $d; return $this; }
    public function getCapacity(): int { return $this->capacity; }
    public function setCapacity(int $c): static { $this->capacity = $c; return $this; }
    public function getMode(): SessionMode { return $this->mode; }
    public function setMode(SessionMode $m): static { $this->mode = $m; return $this; }
    public function getLocation(): ?string { return $this->location; }
    public function setLocation(?string $l): static { $this->location = $l; return $this; }
    public function getTrainer(): ?string { return $this->trainer; }
    public function setTrainer(?string $t): static { $this->trainer = $t; return $this; }

    /** @return Collection<int, Enrollment> */
    public function getEnrollments(): Collection { return $this->enrollments; }

    public function getConfirmedCount(): int
    {
        return $this->enrollments->filter(
            fn (Enrollment $e) => \in_array($e->getStatus(), [EnrollmentStatus::CONFIRMED, EnrollmentStatus::COMPLETED], true)
        )->count();
    }

    public function getWaitingCount(): int
    {
        return $this->enrollments->filter(fn (Enrollment $e) => EnrollmentStatus::WAITING_LIST === $e->getStatus())->count();
    }

    public function getRemainingSeats(): int { return max(0, $this->capacity - $this->getConfirmedCount()); }
    public function isFull(): bool { return 0 === $this->getRemainingSeats(); }
    public function isPast(): bool { return $this->startAt <= new \DateTimeImmutable(); }
    public function getFillRate(): int { return $this->capacity > 0 ? (int) round(100 * $this->getConfirmedCount() / $this->capacity) : 0; }

    public function __toString(): string
    {
        return sprintf('%s — %s', $this->course?->getTitle(), $this->startAt?->format('d/m/Y H:i'));
    }
}
