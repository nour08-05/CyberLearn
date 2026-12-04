<?php

namespace App\Entity;

use App\Repository\HintUnlockRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HintUnlockRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_hint_unlock', columns: ['user_id', 'hint_id'])]
class HintUnlock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Hint $hint = null;

    #[ORM\Column]
    private \DateTimeImmutable $unlockedAt;

    public function __construct(User $user, Hint $hint)
    {
        $this->user = $user;
        $this->hint = $hint;
        $this->unlockedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function getHint(): ?Hint { return $this->hint; }
    public function getUnlockedAt(): \DateTimeImmutable { return $this->unlockedAt; }
}
