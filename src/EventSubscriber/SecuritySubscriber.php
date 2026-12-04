<?php

namespace App\EventSubscriber;

use App\Entity\User;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\LoginFailureEvent;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

/** Trace les connexions dans le journal d'audit. */
final class SecuritySubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly EntityManagerInterface $em, private readonly AuditLogger $audit)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => 'onLoginSuccess',
            LoginFailureEvent::class => 'onLoginFailure',
        ];
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        if (!$user instanceof User) {
            return;
        }
        $user->setLastLoginAt(new \DateTimeImmutable());
        if ($user->isAdmin()) {
            $this->audit->log('admin.login', $user, [], $user, false);
        }
        $this->em->flush();
    }

    public function onLoginFailure(LoginFailureEvent $event): void
    {
        $email = (string) $event->getRequest()->request->get('email', '');
        $this->audit->log('login.failure', null, ['email' => mb_substr($email, 0, 180), 'reason' => $event->getException()->getMessageKey()]);
    }
}
