<?php

namespace App\Entity;

use App\Repository\SubmissionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SubmissionRepository::class)]
#[ORM\Index(name: 'idx_submission_correct', columns: ['is_correct'])]
class Submission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'submissions')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'submissions')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Challenge $challenge = null;

    /** Empreinte de la saisie (HMAC) : la tentative n'est jamais stockée en clair. */
    #[ORM\Column(length: 64)]
    private ?string $submittedHash = null;

    #[ORM\Column]
    private bool $isCorrect = false;

    #[ORM\Column]
    private int $pointsAwarded = 0;

    #[ORM\Column]
    private bool $isFirstBlood = false;

    /** IP hachée (pseudonymisation RGPD) */
    #[ORM\Column(length: 64, nullable: true)]
    private ?string $ipHash = null;

    #[ORM\Column]
    private bool $isInvalidated = false;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }
    public function getChallenge(): ?Challenge { return $this->challenge; }
    public function setChallenge(?Challenge $c): static { $this->challenge = $c; return $this; }
    public function getSubmittedHash(): ?string { return $this->submittedHash; }
    public function setSubmittedHash(string $h): static { $this->submittedHash = $h; return $this; }
    public function isCorrect(): bool { return $this->isCorrect; }
    public function setIsCorrect(bool $c): static { $this->isCorrect = $c; return $this; }
    public function getPointsAwarded(): int { return $this->pointsAwarded; }
    public function setPointsAwarded(int $p): static { $this->pointsAwarded = $p; return $this; }
    public function isFirstBlood(): bool { return $this->isFirstBlood; }
    public function setIsFirstBlood(bool $f): static { $this->isFirstBlood = $f; return $this; }
    public function getIpHash(): ?string { return $this->ipHash; }
    public function setIpHash(?string $h): static { $this->ipHash = $h; return $this; }
    public function isInvalidated(): bool { return $this->isInvalidated; }
    public function setIsInvalidated(bool $i): static { $this->isInvalidated = $i; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $d): static { $this->createdAt = $d; return $this; }
}
