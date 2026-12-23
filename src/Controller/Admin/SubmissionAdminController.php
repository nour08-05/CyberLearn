<?php

namespace App\Controller\Admin;

use App\Entity\Submission;
use App\Repository\ChallengeRepository;
use App\Repository\SubmissionRepository;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/soumissions', name: 'admin_submission_')]
#[IsGranted('ROLE_ADMIN')]
class SubmissionAdminController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(Request $request, SubmissionRepository $repo, ChallengeRepository $challenges): Response
    {
        $challenge = $request->query->getInt('defi') ?: null;
        $pseudo = mb_substr(trim((string) $request->query->get('pseudo', '')), 0, 30) ?: null;
        $result = \in_array($request->query->get('resultat'), ['ok', 'ko'], true) ? $request->query->get('resultat') : null;

        return $this->render('admin/submission/index.html.twig', [
            'items' => $repo->search($challenge, $pseudo, $result),
            'challenges' => $challenges->findBy([], ['title' => 'ASC']),
            'filters' => ['defi' => $challenge, 'pseudo' => $pseudo, 'resultat' => $result],
        ]);
    }

    /** Invalide une résolution suspecte : retire les points et journalise l'action. */
    #[Route('/{id}/invalider', name: 'invalidate', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function invalidate(Submission $submission, Request $request, EntityManagerInterface $em, AuditLogger $audit): Response
    {
        if (!$this->isCsrfTokenValid('invalidate'.$submission->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($submission->isCorrect() && !$submission->isInvalidated()) {
            // invalide aussi les autres bonnes réponses du même joueur sur ce défi
            foreach ($em->getRepository(Submission::class)->findBy(['user' => $submission->getUser(), 'challenge' => $submission->getChallenge(), 'isCorrect' => true]) as $s) {
                $s->setIsInvalidated(true);
            }
            $submission->getUser()->addScore(-$submission->getPointsAwarded());
            if ($submission->getPointsAwarded() > 0) {
                $submission->getChallenge()->setSolveCount($submission->getChallenge()->getSolveCount() - 1);
            }
            $em->flush();
            $audit->log('submission.invalidate', $submission, [
                'user' => $submission->getUser()->getPseudo(),
                'challenge' => $submission->getChallenge()->getTitle(),
                'points' => $submission->getPointsAwarded(),
            ]);
            $this->addFlash('success', sprintf('Soumission invalidée : −%d points pour %s.', $submission->getPointsAwarded(), $submission->getUser()->getPseudo()));
        }

        return $this->redirectToRoute('admin_submission_index');
    }
}