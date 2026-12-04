<?php

namespace App\Controller;

use App\Entity\Course;
use App\Entity\CourseSession;
use App\Entity\Enrollment;
use App\Entity\User;
use App\Enum\Level;
use App\Repository\CategoryRepository;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\SubmissionRepository;
use App\Security\Voter\CourseVoter;
use App\Security\Voter\EnrollmentVoter;
use App\Service\EnrollmentService;
use App\Service\FileUploader;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/cours')]
class CourseController extends AbstractController
{
    #[Route('', name: 'app_course_index')]
    public function index(Request $request, CourseRepository $courses, CategoryRepository $categories): Response
    {
        $q = mb_substr(trim((string) $request->query->get('q', '')), 0, 100);
        $cat = $request->query->get('categorie');
        $level = Level::tryFrom((string) $request->query->get('niveau'))?->value;

        return $this->render('course/index.html.twig', [
            'courses' => $courses->findPublished($q ?: null, $cat ?: null, $level),
            'categories' => $categories->findBy([], ['name' => 'ASC']),
            'levels' => Level::cases(),
            'filters' => ['q' => $q, 'categorie' => $cat, 'niveau' => $level],
        ]);
    }

    #[Route('/{slug}', name: 'app_course_show', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Course $course, EnrollmentRepository $enrollments, SubmissionRepository $submissions): Response
    {
        if (!$course->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException();
        }
        $user = $this->getUser();
        $enrollment = $user instanceof User ? $enrollments->findActiveForCourse($user, $course) : null;

        return $this->render('course/show.html.twig', [
            'course' => $course,
            'enrollment' => $enrollment,
            'solvedIds' => $user instanceof User ? $submissions->solvedChallengeIds($user) : [],
        ]);
    }

    #[Route('/session/{id}/reserver', name: 'app_session_book', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function book(CourseSession $session, Request $request, EnrollmentService $service): Response
    {
        if (!$this->isCsrfTokenValid('book'.$session->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        /** @var User $user */
        $user = $this->getUser();
        try {
            $e = $service->book($user, $session);
            $this->addFlash('success', $e->getStatus()->value === 'confirmed'
                ? 'Réservation confirmée ! Le support de cours est maintenant téléchargeable.'
                : "La session est complète : vous êtes en liste d'attente (rang {$session->getWaitingCount()}).");
        } catch (\DomainException $ex) {
            $this->addFlash('danger', $ex->getMessage());
        }

        return $this->redirectToRoute('app_course_show', ['slug' => $session->getCourse()->getSlug()]);
    }

    #[Route('/reservation/{id}/annuler', name: 'app_enrollment_cancel', methods: ['POST'])]
    #[IsGranted(EnrollmentVoter::CANCEL, subject: 'enrollment')]
    public function cancel(Enrollment $enrollment, Request $request, EnrollmentService $service): Response
    {
        if (!$this->isCsrfTokenValid('cancel'.$enrollment->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        try {
            $service->cancel($enrollment);
            $this->addFlash('success', 'Réservation annulée.');
        } catch (\DomainException $ex) {
            $this->addFlash('danger', $ex->getMessage());
        }

        return $this->redirect($request->headers->get('referer') && str_contains((string) $request->headers->get('referer'), $request->getHost())
            ? (string) $request->headers->get('referer')
            : $this->generateUrl('app_profile'));
    }

    /** Téléchargement protégé : vérifie la réservation (Voter) avant de servir le fichier. */
    #[Route('/{slug}/support', name: 'app_course_download', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function download(#[MapEntity(mapping: ['slug' => 'slug'])] Course $course, FileUploader $uploader): Response
    {
        $this->denyAccessUnlessGranted(CourseVoter::DOWNLOAD, $course, 'Réservez une session pour accéder au support.');
        if (!$course->getSupportFile() || !is_file($path = $uploader->getPath('courses', $course->getSupportFile()))) {
            throw $this->createNotFoundException('Support indisponible.');
        }

        $response = new BinaryFileResponse($path);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $course->getSupportOriginalName() ?? 'support.pdf');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }
}
