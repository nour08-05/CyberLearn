<?php

namespace App\Controller\Admin;

use App\Entity\Enrollment;
use App\Enum\EnrollmentStatus;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Service\AuditLogger;
use App\Service\EnrollmentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/reservations', name: 'admin_enrollment_')]
#[IsGranted('ROLE_ADMIN')]
class EnrollmentAdminController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(Request $request, EnrollmentRepository $repo, CourseRepository $courses): Response
    {
        $status = $request->query->get('statut');
        $course = $request->query->getInt('cours') ?: null;

        return $this->render('admin/enrollment/index.html.twig', [
            'items' => $repo->search($status, $course),
            'courses' => $courses->findBy([], ['title' => 'ASC']),
            'statuses' => EnrollmentStatus::cases(),
            'filters' => ['statut' => $status, 'cours' => $course],
        ]);
    }

    #[Route('/export', name: 'export')]
    public function export(Request $request, EnrollmentRepository $repo): StreamedResponse
    {
        $items = $repo->search($request->query->get('statut'), $request->query->getInt('cours') ?: null);
        $response = new StreamedResponse(function () use ($items) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Apprenant', 'E-mail', 'Cours', 'Session', 'Statut', 'Progression', 'Réservé le'], ';');
            foreach ($items as $e) {
                // préfixe les cellules commençant par = + - @ : protège contre l'injection de formules CSV
                $safe = fn (?string $v) => preg_match('/^[=+\-@]/', (string) $v) ? "'".$v : $v;
                fputcsv($out, [
                    $safe($e->getUser()->getPseudo()), $safe($e->getUser()->getEmail()), $safe($e->getCourse()->getTitle()),
                    $e->getSession()->getStartAt()->format('d/m/Y H:i'), $e->getStatus()->label(), $e->getProgress().' %', $e->getCreatedAt()->format('d/m/Y H:i'),
                ], ';');
            }
            fclose($out);
        });
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="reservations.csv"');

        return $response;
    }

    #[Route('/{id}/statut', name: 'status', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function status(Enrollment $enrollment, Request $request, EnrollmentService $service, EntityManagerInterface $em, AuditLogger $audit): Response
    {
        if (!$this->isCsrfTokenValid('enroll_status'.$enrollment->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $new = EnrollmentStatus::tryFrom((string) $request->request->get('status'));
        if (EnrollmentStatus::CANCELLED === $new) {
            $promoted = $service->cancel($enrollment, true);
            $this->addFlash('success', 'Réservation annulée.'.($promoted ? ' '.$promoted->getUser()->getPseudo().' passe de la liste d\'attente à confirmé.' : ''));
        } elseif ($new) {
            $enrollment->setStatus($new)->setCancelledAt(null);
            $em->flush();
            $this->addFlash('success', 'Statut mis à jour : '.$new->label().'.');
        }
        $audit->log('enrollment.status', $enrollment, ['status' => $new?->value]);

        return $this->redirectToRoute('admin_enrollment_index', $request->query->all());
    }
}
