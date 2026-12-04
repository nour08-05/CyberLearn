<?php

namespace App\Form\Admin;

use App\Entity\Category;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Nom', 'attr' => ['data-slug-target' => 'source']])
            ->add('slug', TextType::class, ['label' => 'Slug (URL)', 'attr' => ['data-slug-target' => 'slug']])
            ->add('description', TextareaType::class, ['required' => false, 'attr' => ['rows' => 3]])
            ->add('icon', TextType::class, ['label' => 'Icône Bootstrap Icons', 'help' => 'Ex. : globe2, key, search, hdd-network, image, terminal'])
            ->add('color', ChoiceType::class, ['label' => 'Couleur', 'choices' => ['Cyan' => 'cyan', 'Violet' => 'violet', 'Vert' => 'green', 'Orange' => 'orange', 'Rose' => 'pink', 'Bleu' => 'blue']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Category::class]);
    }
}
