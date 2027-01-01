<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\EquatableInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cet e-mail.')]
#[UniqueEntity(fields: ['pseudo'], message: 'Ce pseudo est déjà pris.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface, EquatableInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 30, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 30)]
    #[Assert\Regex(pattern: '/^[a-zA-Z0-9_\-\.]+$/', message: 'Lettres, chiffres, point, tiret et underscore uniquement.')]
    private ?string $pseudo = null;

    /** @var list<string> */
    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column]
    private bool $isBlocked = false;

    #[ORM\Column]
    private int $score = 0;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $lastLoginAt = null;

    /** Date de la dernière résolution : départage les égalités au classement. */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $lastSolveAt = null;

    #[ORM\ManyToOne(inversedBy: 'members')]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?Team $team = null;

    /** @var Collection<int, Enrollment> */
    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Enrollment::class, orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'DESC'])]
    private Collection $enrollments;

    /** @var Collection<int, Submission> */
    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Submission::class, orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'DESC'])]
    private Collection $submissions;

    /** @var Collection<int, UserBadge> */
    #[ORM\OneToMany(mappedBy: 'user', targetEntity: UserBadge::class, orphanRemoval: true)]
    #[ORM\OrderBy(['earnedAt' => 'DESC'])]
    private Collection $userBadges;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->enrollments = new ArrayCollection();
        $this->submissions = new ArrayCollection();
        $this->userBadges = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = mb_strtolower(trim($email)); return $this; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(string $pseudo): static { $this->pseudo = trim($pseudo); return $this; }

    public function getUserIdentifier(): string { return (string) $this->email; }

    /** @return list<string> */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }

    /** @param list<string> $roles */
    public function setRoles(array $roles): static { $this->roles = array_values($roles); return $this; }

    public function isAdmin(): bool { return \in_array('ROLE_ADMIN', $this->roles, true); }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }

    public function eraseCredentials(): void {}

    public function isBlocked(): bool { return $this->isBlocked; }
    public function setIsBlocked(bool $isBlocked): static { $this->isBlocked = $isBlocked; return $this; }

    public function getScore(): int { return $this->score; }
    public function setScore(int $score): static { $this->score = max(0, $score); return $this; }
    public function addScore(int $points): static { $this->score = max(0, $this->score + $points); return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }

    public function getLastLoginAt(): ?\DateTimeImmutable { return $this->lastLoginAt; }
    public function setLastLoginAt(?\DateTimeImmutable $d): static { $this->lastLoginAt = $d; return $this; }

    public function getLastSolveAt(): ?\DateTimeImmutable { return $this->lastSolveAt; }
    public function setLastSolveAt(?\DateTimeImmutable $d): static { $this->lastSolveAt = $d; return $this; }

    public function getTeam(): ?Team { return $this->team; }
    public function setTeam(?Team $team): static { $this->team = $team; return $this; }

    /** @return Collection<int, Enrollment> */
    public function getEnrollments(): Collection { return $this->enrollments; }

    /** @return Collection<int, Submission> */
    public function getSubmissions(): Collection { return $this->submissions; }

    /** @return Collection<int, UserBadge> */
    public function getUserBadges(): Collection { return $this->userBadges; }

    public function getInitials(): string
    {
        return mb_strtoupper(mb_substr((string) $this->pseudo, 0, 2));
    }

    public function __toString(): string { return (string) $this->pseudo; }

    public function isEqualTo(UserInterface $user): bool
    {
        return $user instanceof self
            && !$user->isBlocked()
            && $user->getUserIdentifier() === $this->getUserIdentifier()
            && $user->getPassword() === $this->getPassword()
            && $user->getRoles() === $this->getRoles();
    }
}
