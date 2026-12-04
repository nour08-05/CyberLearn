<?php

namespace App\Controller\Admin;

use App\Entity\Badge;
use App\Form\Admin\BadgeType;
use App\Service\FileUploader;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/badges', name: 'admin_badge_')]
class BadgeCrudController extends AbstractCrudController
{
    public function __construct(EntityManagerInterface $em, AuditLogger $audit, private readonly FileUploader $uploader)
    {
        parent::__construct($em, $audit);
    }

    protected function config(): array
    {
        return [
            'entity' => Badge::class, 'form' => BadgeType::class, 'route' => 'admin_badge',
            'title' => 'Badges', 'singular' => 'badge', 'icon' => 'award',
            'order' => ['name' => 'ASC'],
            'columns' => [['', 'this', 'badge'], ['Nom', 'name'], ['Règle', 'ruleType.label'], ['Seuil', 'threshold'], ['Obtenu par', 'userBadges', 'count']],
        ];
    }

    protected function beforeSave(object $entity, FormInterface $form, bool $isNew): void
    {
        /** @var Badge $entity */
        if ($file = $form->get('imageUpload')->getData()) {
            $this->uploader->remove('badges', $entity->getImage());
            [$stored] = $this->uploader->upload($file, 'badges');
            $entity->setImage($stored);
        }
    }
}
