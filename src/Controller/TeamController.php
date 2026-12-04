<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\User;
use App\Form\TeamType;
use App\Repository\TeamRepository;
use App\Security\Voter\TeamVoter;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/equipe')]
#[IsGranted('ROLE_USER')]
class TeamController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    #[Route('', name: 'app_team')]
    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $team = new Team();
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if (!$user->getTeam() && $form->isSubmitted() && $form->isValid()) {
            $team->setCaptain($user)->addMember($user);
            $this->em->persist($team);
            $this->em->flush();
            $this->addFlash('success', 'Équipe créée ! Partagez le code d\'invitation avec vos coéquipiers.');

            return $this->redirectToRoute('app_team');
        }

        return $this->render('team/index.html.twig', ['team' => $user->getTeam(), 'form' => $form]);
    }

    #[Route('/rejoindre', name: 'app_team_join', methods: ['POST'])]
    public function join(Request $request, TeamRepository $teams): Response
    {
        $this->checkCsrf($request, 'team_join');
        /** @var User $user */
        $user = $this->getUser();
        $code = strtoupper(preg_replace('/[^A-Fa-f0-9]/', '', (string) $request->request->get('code')) ?? '');
        $team = $code ? $teams->findOneBy(['inviteCode' => $code]) : null;

        if ($user->getTeam()) {
            $this->addFlash('danger', 'Vous faites déjà partie d\'une équipe.');
        } elseif (!$team) {
            $this->addFlash('danger', 'Code d\'invitation invalide.');
        } elseif ($team->isFull()) {
            $this->addFlash('danger', sprintf('Cette équipe est complète (%d membres max).', Team::MAX_MEMBERS));
        } else {
            $team->addMember($user);
            $this->em->flush();
            $this->addFlash('success', 'Vous avez rejoint l\'équipe '.$team->getName().' !');
        }

        return $this->redirectToRoute('app_team');
    }

    #[Route('/quitter', name: 'app_team_leave', methods: ['POST'])]
    public function leave(Request $request): Response
    {
        $this->checkCsrf($request, 'team_leave');
        /** @var User $user */
        $user = $this->getUser();
        if ($team = $user->getTeam()) {
            $team->removeMember($user);
            if ($team->getMembers()->isEmpty()) {
                $this->em->remove($team);
            } elseif ($team->getCaptain() === $user) {
                $team->setCaptain($team->getMembers()->first() ?: null);
            }
            $this->em->flush();
            $this->addFlash('info', 'Vous avez quitté l\'équipe.');
        }

        return $this->redirectToRoute('app_team');
    }

    #[Route('/{id}/code', name: 'app_team_regenerate', methods: ['POST'])]
    #[IsGranted(TeamVoter::MANAGE, subject: 'team')]
    public function regenerate(Team $team, Request $request): Response
    {
        $this->checkCsrf($request, 'team_code'.$team->getId());
        $team->regenerateInviteCode();
        $this->em->flush();
        $this->addFlash('success', 'Nouveau code généré : l\'ancien ne fonctionne plus.');

        return $this->redirectToRoute('app_team');
    }

    #[Route('/{id}/exclure/{member}', name: 'app_team_kick', methods: ['POST'])]
    #[IsGranted(TeamVoter::MANAGE, subject: 'team')]
    public function kick(#[MapEntity(id: 'id')] Team $team, #[MapEntity(id: 'member')] User $member, Request $request): Response
    {
        $this->checkCsrf($request, 'team_kick'.$member->getId());
        if ($member->getTeam() === $team && $member !== $team->getCaptain()) {
            $team->removeMember($member);
            $this->em->flush();
            $this->addFlash('info', $member->getPseudo().' a été retiré de l\'équipe.');
        }

        return $this->redirectToRoute('app_team');
    }

    private function checkCsrf(Request $request, string $id): void
    {
        if (!$this->isCsrfTokenValid($id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
    }
}
