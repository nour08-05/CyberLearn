<?php

namespace App\Entity;

use App\Repository\HintRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: HintRepository::class)]
class Hint
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'hints')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Challenge $challenge = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    #[Assert\Length(max: 1000)]
    private ?string $content = null;

    #[ORM\Column]
    #[Assert\Range(min: 0, max: 500)]
    private int $cost = 10;

    #[ORM\Column]
    private int $position = 1;

    public function getId(): ?int { return $this->id; }
    public function getChallenge(): ?Challenge { return $this->challenge; }
    public function setChallenge(?Challenge $c): static { $this->challenge = $c; return $this; }
    public function getContent(): ?string { return $this->content; }
    public function setContent(?string $c): static { $this->content = $c; return $this; }
    public function getCost(): int { return $this->cost; }
    public function setCost(int $c): static { $this->cost = $c; return $this; }
    public function getPosition(): int { return $this->position; }
    public function setPosition(int $p): static { $this->position = $p; return $this; }
    public function __toString(): string { return sprintf('Indice %d (−%d pts)', $this->position, $this->cost); }
}
