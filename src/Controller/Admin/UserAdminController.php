<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\Admin\UserAdminType;
use App\Repository\UserRepository;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/utilisateurs', name: 'admin_user_')]
#[IsGranted('ROLE_ADMIN')]
class UserAdminController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $em, private readonly AuditLogger $audit)
    {
    }

    #[Route('', name: 'index')]
    public function index(Request $request, UserRepository $users): Response
    {
        $q = mb_substr(trim((string) $request->query->get('q', '')), 0, 100);

        return $this->render('admin/user/index.html.twig', ['users' => $users->search($q ?: null), 'q' => $q]);
    }

    #[Route('/{id}/modifier', name: 'edit', requirements: ['id' => '\d+'])]
    public function edit(User $user, Request $request): Response
    {
        $form = $this->createForm(UserAdminType::class, $user);
        $wasBlocked = $user->isBlocked();
        $wasAdmin = $user->isAdmin();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $makeAdmin = (bool) $form->get('isAdminRole')->getData();
            if ($user === $this->getUser() && (!$makeAdmin || $user->isBlocked())) {
                $this->addFlash('danger', 'Vous ne pouvez pas retirer vos propres droits ni bloquer votre compte.');

                return $this->redirectToRoute('admin_user_edit', ['id' => $user->getId()]);
            }
            $user->setRoles($makeAdmin ? ['ROLE_ADMIN'] : []);
            $this->em->flush();
            if ($wasBlocked !== $user->isBlocked()) {
                $this->audit->log($user->isBlocked() ? 'user.block' : 'user.unblock', $user, ['pseudo' => $user->getPseudo()]);
            }
            if ($wasAdmin !== $makeAdmin) {
                $this->audit->log('user.role_change', $user, ['pseudo' => $user->getPseudo(), 'admin' => $makeAdmin]);
            }
            $this->addFlash('success', 'Utilisateur mis à jour.');

            return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin/user/edit.html.twig', ['user' => $user, 'form' => $form]);
    }

    #[Route('/{id}/bloquer', name: 'toggle_block', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function toggleBlock(User $user, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('block'.$user->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas bloquer votre propre compte.');
        } else {
            $user->setIsBlocked(!$user->isBlocked());
            $this->em->flush();
            $this->audit->log($user->isBlocked() ? 'user.block' : 'user.unblock', $user, ['pseudo' => $user->getPseudo()]);
            $this->addFlash('success', $user->getPseudo().($user->isBlocked() ? ' est bloqué.' : ' est débloqué.'));
        }

        return $this->redirectToRoute('admin_user_index');
    }
}
