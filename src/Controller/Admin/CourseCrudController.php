<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Entity\CourseSession;
use App\Form\Admin\CourseSessionType;
use App\Form\Admin\CourseType;
use App\Service\AuditLogger;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/cours', name: 'admin_course_')]
class CourseCrudController extends AbstractCrudController
{
    public function __construct(EntityManagerInterface $em, AuditLogger $audit, private readonly FileUploader $uploader)
    {
        parent::__construct($em, $audit);
    }

    protected function config(): array
    {
        return [
            'entity' => Course::class, 'form' => CourseType::class, 'route' => 'admin_course',
            'title' => 'Cours', 'singular' => 'cours', 'icon' => 'journal-code',
            'order' => ['createdAt' => 'DESC'],
            'columns' => [['Titre', 'title'], ['Catégorie', 'category.name'], ['Niveau', 'level.label'], ['Sessions', 'sessions', 'count'], ['Support', 'supportOriginalName', 'file'], ['Publié', 'isPublished', 'bool']],
            'extraActions' => [['route' => 'admin_course_sessions', 'icon' => 'calendar-event', 'label' => 'Sessions']],
        ];
    }

    protected function beforeSave(object $entity, FormInterface $form, bool $isNew): void
    {
        /** @var Course $entity */
        if ($file = $form->get('supportUpload')->getData()) {
            $this->uploader->remove('courses', $entity->getSupportFile());
            [$stored, $original] = $this->uploader->upload($file, 'courses');
            $entity->setSupportFile($stored)->setSupportOriginalName($original);
        }
    }

    #[Route('/{id}/sessions', name: 'sessions', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function sessions(Course $course, Request $request): Response
    {
        $session = (new CourseSession())->setStartAt(new \DateTimeImmutable('+7 days 09:00'))->setEndAt(new \DateTimeImmutable('+7 days 17:00'));
        $form = $this->createForm(CourseSessionType::class, $session);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $course->addSession($session);
            $this->em->persist($session);
            $this->em->flush();
            $this->audit->log('session.create', $session, ['course' => $course->getTitle()]);
            $this->addFlash('success', 'Session ajoutée.');

            return $this->redirectToRoute('admin_course_sessions', ['id' => $course->getId()]);
        }

        return $this->render('admin/course/sessions.html.twig', ['course' => $course, 'form' => $form]);
    }

    #[Route('/session/{id}/modifier', name: 'session_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function sessionEdit(#[MapEntity(id: 'id')] CourseSession $session, Request $request): Response
    {
        $form = $this->createForm(CourseSessionType::class, $session);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            $this->addFlash('success', 'Session mise à jour.');

            return $this->redirectToRoute('admin_course_sessions', ['id' => $session->getCourse()->getId()]);
        }

        return $this->render('admin/course/session_edit.html.twig', ['session' => $session, 'form' => $form]);
    }

    #[Route('/session/{id}/supprimer', name: 'session_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function sessionDelete(#[MapEntity(id: 'id')] CourseSession $session, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete_session'.$session->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $courseId = $session->getCourse()->getId();
        $this->audit->log('session.delete', $session, ['enrollments' => $session->getEnrollments()->count()], null, false);
        $this->em->remove($session);
        $this->em->flush();
        $this->addFlash('success', 'Session supprimée.');

        return $this->redirectToRoute('admin_course_sessions', ['id' => $courseId]);
    }
}
