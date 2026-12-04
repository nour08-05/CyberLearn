<?php

namespace App\Controller;

use App\Repository\SubmissionRepository;
use App\Repository\TeamRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LeaderboardController extends AbstractController
{
    #[Route('/classement', name: 'app_leaderboard')]
    public function index(Request $request, UserRepository $users, TeamRepository $teams, SubmissionRepository $submissions): Response
    {
        $tab = 'equipes' === $request->query->get('vue') ? 'teams' : 'users';

        return $this->render('leaderboard/index.html.twig', [
            'tab' => $tab,
            'users' => $users->leaderboard(50),
            'teams' => $teams->leaderboard(50),
            'activity' => $submissions->recentSolves(10),
        ]);
    }
}
