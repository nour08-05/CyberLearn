<?php

namespace App\Controller\Admin;

use App\Entity\Team;
use App\Form\Admin\TeamAdminType;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/equipes', name: 'admin_team_')]
class TeamCrudController extends AbstractCrudController
{
    protected function config(): array
    {
        return [
            'entity' => Team::class, 'form' => TeamAdminType::class, 'route' => 'admin_team',
            'title' => 'Équipes', 'singular' => 'équipe', 'icon' => 'people',
            'order' => ['name' => 'ASC'],
            'columns' => [['Nom', 'name'], ['Capitaine', 'captain.pseudo'], ['Membres', 'members', 'count'], ['Score', 'score'], ['Code', 'inviteCode', 'code'], ['Créée le', 'createdAt', 'date']],
        ];
    }
}
