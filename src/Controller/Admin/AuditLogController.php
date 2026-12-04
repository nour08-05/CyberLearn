<?php

namespace App\Controller\Admin;

use App\Repository\AuditLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** Journal d'audit : lecture seule, aucune route de modification ou de suppression. */
#[IsGranted('ROLE_ADMIN')]
class AuditLogController extends AbstractController
{
    #[Route('/admin/journal', name: 'admin_audit_index')]
    public function index(Request $request, AuditLogRepository $repo): Response
    {
        $action = $request->query->get('action') ?: null;

        return $this->render('admin/audit/index.html.twig', [
            'items' => $repo->search($action),
            'actions' => $repo->distinctActions(),
            'current' => $action,
        ]);
    }
}
