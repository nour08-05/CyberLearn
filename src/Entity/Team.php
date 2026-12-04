<?php

namespace App\Entity;

use App\Repository\TeamRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TeamRepository::class)]
#[UniqueEntity('name', message: 'Ce nom d\'équipe est déjà pris.')]
class Team
{
    public const MAX_MEMBERS = 4;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 40)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 16, unique: true)]
    private string $inviteCode;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?User $captain = null;

    /** @var Collection<int, User> */
    #[ORM\OneToMany(mappedBy: 'team', targetEntity: User::class)]
    #[ORM\OrderBy(['score' => 'DESC'])]
    private Collection $members;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->members = new ArrayCollection();
        $this->regenerateInviteCode();
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $n): static { $this->name = trim($n); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $d): static { $this->description = $d; return $this; }
    public function getInviteCode(): string { return $this->inviteCode; }

    /** Code aléatoire cryptographiquement sûr (random_bytes) */
    public function regenerateInviteCode(): static
    {
        $this->inviteCode = strtoupper(bin2hex(random_bytes(4)));

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getCaptain(): ?User { return $this->captain; }
    public function setCaptain(?User $c): static { $this->captain = $c; return $this; }

    /** @return Collection<int, User> */
    public function getMembers(): Collection { return $this->members; }
    public function addMember(User $u): static
    {
        if (!$this->members->contains($u)) {
            $this->members->add($u);
            $u->setTeam($this);
        }

        return $this;
    }
    public function removeMember(User $u): static
    {
        if ($this->members->removeElement($u) && $u->getTeam() === $this) {
            $u->setTeam(null);
        }

        return $this;
    }

    public function isFull(): bool { return $this->members->count() >= self::MAX_MEMBERS; }

    public function getScore(): int
    {
        return array_sum($this->members->map(fn (User $u) => $u->getScore())->toArray());
    }

    public function __toString(): string { return (string) $this->name; }
}
