<?php

namespace App\Entity;

use App\Enum\BadgeRule;
use App\Repository\BadgeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BadgeRepository::class)]
#[UniqueEntity('name')]
class Badge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 60, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 60)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $description = null;

    /** Image uploadée (stockée hors du dossier public) */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    /** Icône Bootstrap Icons utilisée si aucune image */
    #[ORM\Column(length: 40)]
    #[Assert\Regex('/^[a-z0-9\-]+$/')]
    private string $icon = 'award';

    #[ORM\Column(length: 30, enumType: BadgeRule::class)]
    private BadgeRule $ruleType = BadgeRule::FIRST_SOLVE;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 100000)]
    private int $threshold = 1;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?Category $category = null;

    /** @var Collection<int, UserBadge> */
    #[ORM\OneToMany(mappedBy: 'badge', targetEntity: UserBadge::class, orphanRemoval: true)]
    private Collection $userBadges;

    public function __construct()
    {
        $this->userBadges = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $n): static { $this->name = $n; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $d): static { $this->description = $d; return $this; }
    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $i): static { $this->image = $i; return $this; }
    public function getIcon(): string { return $this->icon; }
    public function setIcon(string $i): static { $this->icon = $i; return $this; }
    public function getRuleType(): BadgeRule { return $this->ruleType; }
    public function setRuleType(BadgeRule $r): static { $this->ruleType = $r; return $this; }
    public function getThreshold(): int { return $this->threshold; }
    public function setThreshold(int $t): static { $this->threshold = $t; return $this; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $c): static { $this->category = $c; return $this; }
    /** @return Collection<int, UserBadge> */
    public function getUserBadges(): Collection { return $this->userBadges; }
    public function __toString(): string { return (string) $this->name; }
}
