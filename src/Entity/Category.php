<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[UniqueEntity('name')]
#[UniqueEntity('slug')]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 60, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 60)]
    private ?string $name = null;

    #[ORM\Column(length: 80, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z0-9\-]+$/', message: 'Minuscules, chiffres et tirets uniquement.')]
    private ?string $slug = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 2000)]
    private ?string $description = null;

    /** Nom d'une icône Bootstrap Icons, ex. "globe2" */
    #[ORM\Column(length: 40)]
    #[Assert\NotBlank]
    #[Assert\Regex('/^[a-z0-9\-]+$/')]
    private string $icon = 'shield-lock';

    /** Couleur d'accent (classe utilitaire) */
    #[ORM\Column(length: 20)]
    #[Assert\Choice(['cyan', 'violet', 'green', 'orange', 'pink', 'blue'])]
    private string $color = 'cyan';

    /** @var Collection<int, Course> */
    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Course::class)]
    private Collection $courses;

    /** @var Collection<int, Challenge> */
    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Challenge::class)]
    private Collection $challenges;

    public function __construct()
    {
        $this->courses = new ArrayCollection();
        $this->challenges = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $d): static { $this->description = $d; return $this; }
    public function getIcon(): string { return $this->icon; }
    public function setIcon(string $icon): static { $this->icon = $icon; return $this; }
    public function getColor(): string { return $this->color; }
    public function setColor(string $color): static { $this->color = $color; return $this; }
    /** @return Collection<int, Course> */
    public function getCourses(): Collection { return $this->courses; }
    /** @return Collection<int, Challenge> */
    public function getChallenges(): Collection { return $this->challenges; }
    public function __toString(): string { return (string) $this->name; }
}
