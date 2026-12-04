<?php

namespace App\Entity;

use App\Enum\Level;
use App\Repository\CourseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CourseRepository::class)]
#[UniqueEntity('slug')]
class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private ?string $title = null;

    #[ORM\Column(length: 170, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z0-9\-]+$/', message: 'Minuscules, chiffres et tirets uniquement.')]
    private ?string $slug = null;

    #[ORM\Column(length: 300)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 300)]
    private ?string $summary = null;

    /** Contenu en Markdown (converti puis nettoyé à l'affichage) */
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    private ?string $content = null;

    #[ORM\Column(length: 20, enumType: Level::class)]
    private Level $level = Level::BEGINNER;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 200)]
    private int $durationHours = 4;

    /** Nom du fichier stocké dans var/uploads/courses (jamais exposé publiquement) */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $supportFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $supportOriginalName = null;

    #[ORM\Column]
    private bool $isPublished = false;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(inversedBy: 'courses')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Category $category = null;

    /** @var Collection<int, CourseSession> */
    #[ORM\OneToMany(mappedBy: 'course', targetEntity: CourseSession::class, orphanRemoval: true, cascade: ['persist'])]
    #[ORM\OrderBy(['startAt' => 'ASC'])]
    private Collection $sessions;

    /** @var Collection<int, Challenge> */
    #[ORM\OneToMany(mappedBy: 'course', targetEntity: Challenge::class)]
    private Collection $challenges;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->sessions = new ArrayCollection();
        $this->challenges = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }
    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }
    public function getSummary(): ?string { return $this->summary; }
    public function setSummary(string $summary): static { $this->summary = $summary; return $this; }
    public function getContent(): ?string { return $this->content; }
    public function setContent(string $content): static { $this->content = $content; return $this; }
    public function getLevel(): Level { return $this->level; }
    public function setLevel(Level $level): static { $this->level = $level; return $this; }
    public function getDurationHours(): int { return $this->durationHours; }
    public function setDurationHours(int $h): static { $this->durationHours = $h; return $this; }
    public function getSupportFile(): ?string { return $this->supportFile; }
    public function setSupportFile(?string $f): static { $this->supportFile = $f; return $this; }
    public function getSupportOriginalName(): ?string { return $this->supportOriginalName; }
    public function setSupportOriginalName(?string $n): static { $this->supportOriginalName = $n; return $this; }
    public function isPublished(): bool { return $this->isPublished; }
    public function setIsPublished(bool $p): static
    {
        $this->isPublished = $p;
        if ($p && null === $this->publishedAt) {
            $this->publishedAt = new \DateTimeImmutable();
        }

        return $this;
    }
    public function getPublishedAt(): ?\DateTimeImmutable { return $this->publishedAt; }
    public function setPublishedAt(?\DateTimeImmutable $d): static { $this->publishedAt = $d; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $c): static { $this->category = $c; return $this; }

    /** @return Collection<int, CourseSession> */
    public function getSessions(): Collection { return $this->sessions; }
    public function addSession(CourseSession $s): static
    {
        if (!$this->sessions->contains($s)) {
            $this->sessions->add($s);
            $s->setCourse($this);
        }

        return $this;
    }
    public function removeSession(CourseSession $s): static { $this->sessions->removeElement($s); return $this; }

    /** @return Collection<int, CourseSession> */
    public function getUpcomingSessions(): Collection
    {
        $now = new \DateTimeImmutable();

        return $this->sessions->filter(fn (CourseSession $s) => $s->getStartAt() > $now);
    }

    /** @return Collection<int, Challenge> */
    public function getChallenges(): Collection { return $this->challenges; }

    public function __toString(): string { return (string) $this->title; }
}
