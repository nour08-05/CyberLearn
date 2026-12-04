<?php

namespace App\Entity;

use App\Repository\AuditLogRepository;
use Doctrine\ORM\Mapping as ORM;

/** Journal des actions sensibles, en lecture seule. */
#[ORM\Entity(repositoryClass: AuditLogRepository::class, readOnly: true)]
#[ORM\Index(name: 'idx_audit_created', columns: ['created_at'])]
class AuditLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?User $actor = null;

    #[ORM\Column(length: 60)]
    private string $action;

    #[ORM\Column(length: 60, nullable: true)]
    private ?string $entityType = null;

    #[ORM\Column(nullable: true)]
    private ?int $entityId = null;

    /** @var array<string, mixed> */
    #[ORM\Column(type: 'json')]
    private array $details = [];

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $ipHash = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    /** @param array<string, mixed> $details */
    public function __construct(string $action, ?User $actor = null, ?string $entityType = null, ?int $entityId = null, array $details = [], ?string $ipHash = null)
    {
        $this->action = $action;
        $this->actor = $actor;
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->details = $details;
        $this->ipHash = $ipHash;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getActor(): ?User { return $this->actor; }
    public function getAction(): string { return $this->action; }
    public function getEntityType(): ?string { return $this->entityType; }
    public function getEntityId(): ?int { return $this->entityId; }
    /** @return array<string, mixed> */
    public function getDetails(): array { return $this->details; }
    public function getIpHash(): ?string { return $this->ipHash; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
