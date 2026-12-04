<?php

namespace App\Controller;

use App\Repository\ChallengeRepository;
use App\Repository\CourseSessionRepository;
use App\Repository\SubmissionRepository;
use App\Repository\UserRepository;
use App\Service\StatsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ChallengeRepository $challenges, CourseSessionRepository $sessions, UserRepository $users, SubmissionRepository $submissions, StatsService $stats): Response
    {
        return $this->render('home/index.html.twig', [
            'kpis' => $stats->kpis(),
            'featured' => $challenges->bySolves('DESC', 6),
            'sessions' => $sessions->upcoming(3),
            'top' => $users->leaderboard(5),
            'activity' => $submissions->recentSolves(6),
        ]);
    }
}
