<?php

namespace App\Controller;

use App\Entity\Challenge;
use App\Entity\Hint;
use App\Entity\User;
use App\Enum\Difficulty;
use App\Repository\CategoryRepository;
use App\Repository\ChallengeRepository;
use App\Repository\HintUnlockRepository;
use App\Repository\SubmissionRepository;
use App\Service\ChallengeSolver;
use App\Service\FileUploader;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/defis')]
class ChallengeController extends AbstractController
{
    #[Route('', name: 'app_challenge_index')]
    public function index(Request $request, ChallengeRepository $challenges, CategoryRepository $categories, SubmissionRepository $submissions): Response
    {
        $q = mb_substr(trim((string) $request->query->get('q', '')), 0, 100);
        $cat = $request->query->get('categorie');
        $diff = Difficulty::tryFrom((string) $request->query->get('difficulte'))?->value;
        $user = $this->getUser();

        return $this->render('challenge/index.html.twig', [
            'challenges' => $challenges->findPublished($q ?: null, $cat ?: null, $diff),
            'categories' => $categories->findBy([], ['name' => 'ASC']),
            'difficulties' => Difficulty::cases(),
            'filters' => ['q' => $q, 'categorie' => $cat, 'difficulte' => $diff],
            'solvedIds' => $user instanceof User ? $submissions->solvedChallengeIds($user) : [],
        ]);
    }

    #[Route('/{slug}', name: 'app_challenge_show', requirements: ['slug' => '[a-z0-9\-]+'], methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Challenge $challenge, ChallengeSolver $solver, HintUnlockRepository $unlocks, SubmissionRepository $submissions): Response
    {
        $this->assertVisible($challenge);
        $user = $this->getUser();

        return $this->render('challenge/show.html.twig', [
            'challenge' => $challenge,
            'solved' => $user instanceof User && $solver->hasSolved($user, $challenge),
            'potential' => $user instanceof User ? $solver->potentialPoints($user, $challenge) : $challenge->getPoints(),
            'unlockedIds' => $user instanceof User ? $unlocks->unlockedHintIds($user, $challenge) : [],
            'solvers' => $submissions->findBy(['challenge' => $challenge, 'isCorrect' => true, 'isInvalidated' => false], ['createdAt' => 'ASC'], 10),
        ]);
    }

    /**
     * Soumission d'un flag. Répond en JSON (appel fetch du contrôleur Stimulus)
     * ou par redirection si JavaScript est désactivé.
     */
    #[Route('/{slug}/flag', name: 'app_challenge_submit', requirements: ['slug' => '[a-z0-9\-]+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function submit(
        #[MapEntity(mapping: ['slug' => 'slug'])] Challenge $challenge,
        Request $request,
        ChallengeSolver $solver,
        #[Autowire(service: 'limiter.flag_submission')] RateLimiterFactory $flagLimiter,
    ): Response {
        $this->assertVisible($challenge);
        $wantsJson = 'json' === $request->getPreferredFormat() || str_contains((string) $request->headers->get('Accept'), 'application/json');

        if (!$this->isCsrfTokenValid('flag'.$challenge->getId(), (string) $request->request->get('_token'))) {
            return $this->flagResponse($wantsJson, $challenge, ['status' => 'error', 'message' => 'Jeton CSRF invalide. Rechargez la page.'], 403);
        }

        /** @var User $user */
        $user = $this->getUser();
        $limit = $flagLimiter->create('user_'.$user->getId())->consume();
        if (!$limit->isAccepted()) {
            $wait = max(1, $limit->getRetryAfter()->getTimestamp() - time());

            return $this->flagResponse($wantsJson, $challenge, ['status' => 'limited', 'message' => "Trop de tentatives. Réessayez dans {$wait} s.", 'retryAfter' => $wait], 429);
        }

        $flag = (string) $request->request->get('flag', '');
        if ('' === trim($flag) || mb_strlen($flag) > 200) {
            return $this->flagResponse($wantsJson, $challenge, ['status' => 'error', 'message' => 'Flag vide ou trop long.'], 422);
        }

        $r = $solver->submit($user, $challenge, $flag, $request->getClientIp());

        if (!$r['correct']) {
            $payload = ['status' => 'wrong', 'message' => 'Mauvais flag. Essayez encore !', 'remaining' => $limit->getRemainingTokens()];
        } elseif ($r['invalidated'] ?? false) {
            $payload = ['status' => 'already', 'message' => 'Flag correct, mais votre résolution a été invalidée par un administrateur : aucun point.'];
        } elseif ($r['alreadySolved']) {
            $payload = ['status' => 'already', 'message' => 'Correct, mais vous aviez déjà résolu ce défi.'];
        } else {
            $payload = [
                'status' => 'correct',
                'message' => sprintf('Bravo ! +%d points%s', $r['points'], $r['firstBlood'] ? ' (first blood !)' : ''),
                'points' => $r['points'],
                'score' => $user->getScore(),
                'firstBlood' => $r['firstBlood'],
                'badges' => array_map(fn ($b) => ['name' => $b->getName(), 'icon' => $b->getIcon()], $r['badges']),
            ];
        }

        return $this->flagResponse($wantsJson, $challenge, $payload);
    }

    #[Route('/{slug}/indice/{id}', name: 'app_hint_unlock', requirements: ['slug' => '[a-z0-9\-]+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function unlockHint(#[MapEntity(mapping: ['slug' => 'slug'])] Challenge $challenge, #[MapEntity(id: 'id')] Hint $hint, Request $request, ChallengeSolver $solver): Response
    {
        $this->assertVisible($challenge);
        if ($hint->getChallenge() !== $challenge) {
            throw $this->createNotFoundException();
        }
        if (!$this->isCsrfTokenValid('hint'.$hint->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        /** @var User $user */
        $user = $this->getUser();
        $solved = $solver->hasSolved($user, $challenge);
        if ($solver->unlockHint($user, $hint)) {
            $solved
                ? $this->addFlash('info', 'Défi déjà résolu : indice affiché sans coût.')
                : $this->addFlash('warning', sprintf('Indice débloqué : −%d points sur ce défi.', $hint->getCost()));
        }

        return $this->redirectToRoute('app_challenge_show', ['slug' => $challenge->getSlug(), '_fragment' => 'indices']);
    }

    #[Route('/{slug}/fichier', name: 'app_challenge_download', requirements: ['slug' => '[a-z0-9\-]+'])]
    #[IsGranted('ROLE_USER')]
    public function download(#[MapEntity(mapping: ['slug' => 'slug'])] Challenge $challenge, FileUploader $uploader): Response
    {
        $this->assertVisible($challenge);
        if (!$challenge->getAttachment() || !is_file($path = $uploader->getPath('challenges', $challenge->getAttachment()))) {
            throw $this->createNotFoundException('Aucun fichier pour ce défi.');
        }
        $response = new BinaryFileResponse($path);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $challenge->getAttachmentOriginalName() ?? 'challenge.bin');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }

    private function assertVisible(Challenge $challenge): void
    {
        if (!$challenge->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException();
        }
    }

    private function flagResponse(bool $json, Challenge $challenge, array $payload, int $status = 200): Response
    {
        if ($json) {
            return new JsonResponse($payload, $status);
        }
        $type = match ($payload['status']) { 'correct' => 'success', 'wrong', 'error' => 'danger', default => 'warning' };
        $this->addFlash($type, $payload['message']);

        return $this->redirectToRoute('app_challenge_show', ['slug' => $challenge->getSlug()]);
    }
}