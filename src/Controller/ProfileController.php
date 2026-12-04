<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordType;
use App\Form\ProfileType;
use App\Repository\BadgeRepository;
use App\Repository\CategoryRepository;
use App\Repository\SubmissionRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

#[Route('/profil')]
#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('', name: 'app_profile')]
    public function dashboard(UserRepository $users, SubmissionRepository $submissions, CategoryRepository $categories, BadgeRepository $badges, ChartBuilderInterface $charts): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $byCat = $submissions->solvesByCategory($user);
        $labels = array_map(fn ($c) => $c->getName(), $categories->findBy([], ['name' => 'ASC']));

        $radar = $charts->createChart(Chart::TYPE_RADAR);
        $radar->setData([
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Défis résolus',
                'data' => array_map(fn ($l) => $byCat[$l] ?? 0, $labels),
                'backgroundColor' => 'rgba(0, 229, 255, 0.2)',
                'borderColor' => '#00e5ff',
                'pointBackgroundColor' => '#00e5ff',
            ]],
        ]);
        $radar->setOptions([
            'maintainAspectRatio' => false,
            'layout' => ['padding' => 12],
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['r' => ['beginAtZero' => true, 'ticks' => ['stepSize' => 1, 'display' => false], 'grid' => ['color' => 'rgba(255,255,255,0.1)'], 'angleLines' => ['color' => 'rgba(255,255,255,0.1)'], 'pointLabels' => ['color' => '#cbd5e1']]],
        ]);

        $ownedIds = array_map(fn ($ub) => $ub->getBadge()->getId(), $user->getUserBadges()->toArray());

        return $this->render('profile/dashboard.html.twig', [
            'rank' => $users->rankOf($user),
            'solves' => $submissions->countSolves($user),
            'radar' => $radar,
            'allBadges' => $badges->findAll(),
            'ownedIds' => $ownedIds,
            'history' => $submissions->findBy(['user' => $user], ['createdAt' => 'DESC'], 15),
        ]);
    }

    #[Route('/modifier', name: 'app_profile_edit')]
    public function edit(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $profileForm = $this->createForm(ProfileType::class, $user);
        $passwordForm = $this->createForm(ChangePasswordType::class);

        $profileForm->handleRequest($request);
        if ($profileForm->isSubmitted() && $profileForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Profil mis à jour.');

            return $this->redirectToRoute('app_profile_edit');
        }
        if ($profileForm->isSubmitted()) {
            $em->refresh($user);
        }

        $passwordForm->handleRequest($request);
        if ($passwordForm->isSubmitted() && $passwordForm->isValid()) {
            $user->setPassword($hasher->hashPassword($user, $passwordForm->get('newPassword')->getData()));
            $em->flush();
            $this->addFlash('success', 'Mot de passe modifié.');

            return $this->redirectToRoute('app_profile_edit');
        }

        return $this->render('profile/edit.html.twig', ['profileForm' => $profileForm, 'passwordForm' => $passwordForm]);
    }
}
