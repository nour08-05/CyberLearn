<?php

namespace App\Controller\Admin;

use App\Service\AuditLogger;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * CRUD générique du back-office. Chaque sous-classe déclare son entité, son formulaire
 * et ses colonnes ; les routes index/new/edit/delete sont héritées.
 */
#[IsGranted('ROLE_ADMIN')]
abstract class AbstractCrudController extends AbstractController
{
    public function __construct(protected readonly EntityManagerInterface $em, protected readonly AuditLogger $audit)
    {
    }

    /**
     * @return array{entity: class-string, form: class-string, route: string, title: string, singular: string, icon: string,
     *               columns: list<array{0: string, 1: string, 2?: string}>, order?: array<string, string>, formOptions?: array<string, mixed>}
     */
    abstract protected function config(): array;

    /** Point d'extension : uploads, flag, etc. */
    protected function beforeSave(object $entity, FormInterface $form, bool $isNew): void
    {
    }

    protected function createEntity(): object
    {
        $class = $this->config()['entity'];

        return new $class();
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        $c = $this->config();

        return $this->render('admin/crud/index.html.twig', [
            'c' => $c,
            'items' => $this->em->getRepository($c['entity'])->findBy([], $c['order'] ?? ['id' => 'DESC']),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        return $this->handleForm($request, $this->createEntity(), true);
    }

    #[Route('/{id}/modifier', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response
    {
        return $this->handleForm($request, $this->findOr404($id), false);
    }

    #[Route('/{id}/supprimer', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, int $id): Response
    {
        $c = $this->config();
        $entity = $this->findOr404($id);
        if (!$this->isCsrfTokenValid('delete'.$id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        try {
            $label = (string) $entity;
            $this->em->remove($entity);
            $this->em->flush();
            $this->audit->log(strtolower((new \ReflectionClass($entity))->getShortName()).'.delete', null, ['id' => $id, 'label' => $label]);
            $this->addFlash('success', ucfirst($c['singular']).' supprimé(e).');
        } catch (ForeignKeyConstraintViolationException) {
            $this->addFlash('danger', 'Suppression impossible : cet élément est encore utilisé ailleurs.');
        }

        return $this->redirectToRoute($c['route'].'_index');
    }

    protected function handleForm(Request $request, object $entity, bool $isNew): Response
    {
        $c = $this->config();
        $form = $this->createForm($c['form'], $entity, ($c['formOptions'] ?? []) + ($isNew && isset($c['newFormOptions']) ? $c['newFormOptions'] : []));
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->beforeSave($entity, $form, $isNew);
            $this->em->persist($entity);
            $this->em->flush();
            $this->audit->log(strtolower((new \ReflectionClass($entity))->getShortName()).($isNew ? '.create' : '.update'), $entity, ['label' => (string) $entity]);
            $this->addFlash('success', ucfirst($c['singular']).($isNew ? ' créé(e).' : ' mis(e) à jour.'));

            return $this->redirectToRoute($c['route'].'_index');
        }

        return $this->render($c['formTemplate'] ?? 'admin/crud/form.html.twig', [
            'c' => $c,
            'form' => $form,
            'entity' => $entity,
            'isNew' => $isNew,
        ]);
    }

    protected function findOr404(int $id): object
    {
        return $this->em->find($this->config()['entity'], $id) ?? throw $this->createNotFoundException();
    }
}
