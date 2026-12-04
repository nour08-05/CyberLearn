<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use App\Form\Admin\CategoryType;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/categories', name: 'admin_category_')]
class CategoryCrudController extends AbstractCrudController
{
    protected function config(): array
    {
        return [
            'entity' => Category::class, 'form' => CategoryType::class, 'route' => 'admin_category',
            'title' => 'Catégories', 'singular' => 'catégorie', 'icon' => 'tags',
            'order' => ['name' => 'ASC'],
            'columns' => [['', 'icon', 'icon'], ['Nom', 'name'], ['Slug', 'slug', 'code'], ['Cours', 'courses', 'count'], ['Défis', 'challenges', 'count']],
        ];
    }
}
