<?php

namespace App\Controller\Admin;

use App\Entity\Challenge;
use App\Form\Admin\ChallengeType;
use App\Service\AuditLogger;
use App\Service\FileUploader;
use App\Service\FlagHasher;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/defis', name: 'admin_challenge_')]
class ChallengeCrudController extends AbstractCrudController
{
    public function __construct(EntityManagerInterface $em, AuditLogger $audit, private readonly FileUploader $uploader, private readonly FlagHasher $hasher)
    {
        parent::__construct($em, $audit);
    }

    protected function config(): array
    {
        return [
            'entity' => Challenge::class, 'form' => ChallengeType::class, 'route' => 'admin_challenge',
            'title' => 'Défis CTF', 'singular' => 'défi', 'icon' => 'flag',
            'order' => ['createdAt' => 'DESC'],
            'newFormOptions' => ['is_new' => true],
            'formTemplate' => 'admin/challenge/form.html.twig',
            'columns' => [['Titre', 'title'], ['Catégorie', 'category.name'], ['Difficulté', 'difficulty.label'], ['Points', 'points'], ['Indices', 'hints', 'count'], ['Résolu', 'solveCount'], ['Statut', 'status.label']],
        ];
    }

    protected function beforeSave(object $entity, FormInterface $form, bool $isNew): void
    {
        /** @var Challenge $entity */
        $flag = $form->get('plainFlag')->getData();
        if ($flag) {
            $entity->setFlagHash($this->hasher->hash($flag));
            if (!$isNew) {
                $this->audit->log('challenge.flag_reset', $entity, [], null, false);
            }
        }
        if ($file = $form->get('attachmentUpload')->getData()) {
            $this->uploader->remove('challenges', $entity->getAttachment());
            [$stored, $original] = $this->uploader->upload($file, 'challenges');
            $entity->setAttachment($stored)->setAttachmentOriginalName($original);
        }
        foreach ($entity->getHints() as $hint) {
            $hint->setChallenge($entity);
        }
    }
}
