<?php

namespace App\Entity;

use App\Enum\ChallengeStatus;
use App\Enum\Difficulty;
use App\Repository\ChallengeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ChallengeRepository::class)]
#[UniqueEntity('slug')]
class Challenge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    private ?string $title = null;

    #[ORM\Column(length: 140, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z0-9\-]+$/', message: 'Minuscules, chiffres et tirets uniquement.')]
    private ?string $slug = null;

    /** Énoncé en Markdown */
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    private ?string $statement = null;

    #[ORM\Column(length: 20, enumType: Difficulty::class)]
    private Difficulty $difficulty = Difficulty::EASY;

    #[ORM\Column]
    #[Assert\Range(min: 10, max: 1000)]
    private int $points = 100;

    /** HMAC-SHA256 du flag normalisé : le flag en clair n'est jamais stocké. */
    #[ORM\Column(length: 64)]
    private ?string $flagHash = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $attachment = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $attachmentOriginalName = null;

    #[ORM\Column(length: 20, enumType: ChallengeStatus::class)]
    private ChallengeStatus $status = ChallengeStatus::DRAFT;

    #[ORM\Column]
    private int $solveCount = 0;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(inversedBy: 'challenges')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Category $category = null;

    #[ORM\ManyToOne(inversedBy: 'challenges')]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?Course $course = null;

    /** @var Collection<int, Hint> */
    #[ORM\OneToMany(mappedBy: 'challenge', targetEntity: Hint::class, orphanRemoval: true, cascade: ['persist'])]
    #[ORM\OrderBy(['position' => 'ASC'])]
    #[Assert\Valid]
    #[Assert\Count(max: 3, maxMessage: '3 indices maximum par défi.')]
    private Collection $hints;

    /** @var Collection<int, Submission> */
    #[ORM\OneToMany(mappedBy: 'challenge', targetEntity: Submission::class, orphanRemoval: true)]
    private Collection $submissions;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->hints = new ArrayCollection();
        $this->submissions = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $t): static { $this->title = $t; return $this; }
    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $s): static { $this->slug = $s; return $this; }
    public function getStatement(): ?string { return $this->statement; }
    public function setStatement(string $s): static { $this->statement = $s; return $this; }
    public function getDifficulty(): Difficulty { return $this->difficulty; }
    public function setDifficulty(Difficulty $d): static { $this->difficulty = $d; return $this; }
    public function getPoints(): int { return $this->points; }
    public function setPoints(int $p): static { $this->points = $p; return $this; }
    public function getFlagHash(): ?string { return $this->flagHash; }
    public function setFlagHash(string $h): static { $this->flagHash = $h; return $this; }
    public function getAttachment(): ?string { return $this->attachment; }
    public function setAttachment(?string $a): static { $this->attachment = $a; return $this; }
    public function getAttachmentOriginalName(): ?string { return $this->attachmentOriginalName; }
    public function setAttachmentOriginalName(?string $n): static { $this->attachmentOriginalName = $n; return $this; }
    public function getStatus(): ChallengeStatus { return $this->status; }
    public function setStatus(ChallengeStatus $s): static { $this->status = $s; return $this; }
    public function isPublished(): bool { return ChallengeStatus::PUBLISHED === $this->status; }
    public function getSolveCount(): int { return $this->solveCount; }
    public function setSolveCount(int $c): static { $this->solveCount = max(0, $c); return $this; }
    public function incrementSolveCount(): static { ++$this->solveCount; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $c): static { $this->category = $c; return $this; }
    public function getCourse(): ?Course { return $this->course; }
    public function setCourse(?Course $c): static { $this->course = $c; return $this; }

    /** @return Collection<int, Hint> */
    public function getHints(): Collection { return $this->hints; }
    public function addHint(Hint $h): static
    {
        if (!$this->hints->contains($h)) {
            $this->hints->add($h);
            $h->setChallenge($this);
        }

        return $this;
    }
    public function removeHint(Hint $h): static { $this->hints->removeElement($h); return $this; }

    /** @return Collection<int, Submission> */
    public function getSubmissions(): Collection { return $this->submissions; }

    public function __toString(): string { return (string) $this->title; }
}
