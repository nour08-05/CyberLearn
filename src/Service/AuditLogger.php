<?php

namespace App\Service;

use App\Entity\AuditLog;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

final class AuditLogger
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly Security $security,
        private readonly RequestStack $requestStack,
        private readonly FlagHasher $hasher,
    ) {
    }

    /** @param array<string, mixed> $details */
    public function log(string $action, ?object $entity = null, array $details = [], ?User $actor = null, bool $flush = true): void
    {
        $actor ??= $this->security->getUser() instanceof User ? $this->security->getUser() : null;
        $type = $entity ? (new \ReflectionClass($entity))->getShortName() : null;
        $id = $entity && method_exists($entity, 'getId') ? $entity->getId() : null;
        $ip = $this->requestStack->getCurrentRequest()?->getClientIp();

        $this->em->persist(new AuditLog($action, $actor, $type, $id, $details, $this->hasher->hashIp($ip)));
        if ($flush) {
            $this->em->flush();
        }
    }
}
