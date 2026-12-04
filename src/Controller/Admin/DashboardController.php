<?php

namespace App\Controller\Admin;

use App\Repository\AuditLogRepository;
use App\Repository\ChallengeRepository;
use App\Repository\SubmissionRepository;
use App\Service\StatsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(StatsService $stats, ChartBuilderInterface $charts, ChallengeRepository $challenges, SubmissionRepository $submissions, AuditLogRepository $audit): Response
    {
        $weekly = $stats->weekly();
        $growth = $charts->createChart(Chart::TYPE_LINE);
        $growth->setData([
            'labels' => $weekly['labels'],
            'datasets' => [
                ['label' => 'Nouveaux inscrits', 'data' => $weekly['users'], 'borderColor' => '#00e5ff', 'backgroundColor' => 'rgba(0,229,255,.15)', 'fill' => true, 'tension' => .35],
                ['label' => 'Réservations', 'data' => $weekly['bookings'], 'borderColor' => '#a855f7', 'backgroundColor' => 'rgba(168,85,247,.12)', 'fill' => true, 'tension' => .35],
            ],
        ]);
        $growth->setOptions($this->baseOptions());

        $cat = $stats->successByCategory();
        $success = $charts->createChart(Chart::TYPE_BAR);
        $success->setData([
            'labels' => $cat['labels'],
            'datasets' => [['label' => 'Taux de réussite (%)', 'data' => $cat['rates'], 'backgroundColor' => ['#00e5ff', '#a855f7', '#22c55e', '#f97316', '#ec4899', '#3b82f6'], 'borderRadius' => 6]],
        ]);
        $success->setOptions($this->baseOptions(['scales' => ['y' => ['max' => 100, 'beginAtZero' => true]]], false));

        $h = $stats->hintUsage();
        $hints = $charts->createChart(Chart::TYPE_BAR);
        $hints->setData(['labels' => $h['labels'], 'datasets' => [['label' => 'Indices débloqués', 'data' => $h['values'], 'backgroundColor' => '#f59e0b', 'borderRadius' => 6]]]);
        $hints->setOptions($this->baseOptions(['indexAxis' => 'y'], false));

        $statusRows = $stats->enrollmentStatus();
        $labels = ['confirmed' => 'Confirmées', 'waiting_list' => "Liste d'attente", 'cancelled' => 'Annulées', 'completed' => 'Terminées'];
        $donut = $charts->createChart(Chart::TYPE_DOUGHNUT);
        $donut->setData([
            'labels' => array_values(array_intersect_key($labels, $statusRows)),
            'datasets' => [['data' => array_values(array_intersect_key($statusRows, $labels)), 'backgroundColor' => ['#22c55e', '#f59e0b', '#64748b', '#3b82f6'], 'borderWidth' => 0]],
        ]);
        $donut->setOptions(['maintainAspectRatio' => false, 'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['color' => '#cbd5e1']]], 'cutout' => '65%']);

        return $this->render('admin/dashboard.html.twig', [
            'kpis' => $stats->kpis(),
            'growth' => $growth,
            'success' => $success,
            'hints' => $hints,
            'donut' => $donut,
            'mostSolved' => $challenges->bySolves('DESC', 5),
            'leastSolved' => $challenges->bySolves('ASC', 5),
            'recent' => $submissions->recentSolves(6),
            'audit' => $audit->search(null, 6),
        ]);
    }

    private function baseOptions(array $extra = [], bool $legend = true): array
    {
        $grid = ['color' => 'rgba(148,163,184,.12)'];
        $ticks = ['color' => '#94a3b8'];

        return array_replace_recursive([
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => ['legend' => ['display' => $legend, 'labels' => ['color' => '#cbd5e1']]],
            'scales' => ['x' => ['grid' => $grid, 'ticks' => $ticks], 'y' => ['grid' => $grid, 'ticks' => $ticks, 'beginAtZero' => true]],
        ], $extra);
    }
}
