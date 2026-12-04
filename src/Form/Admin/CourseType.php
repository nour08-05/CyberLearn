<?php

namespace App\Form\Admin;

use App\Entity\Category;
use App\Entity\Course;
use App\Enum\Level;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class CourseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titre', 'attr' => ['data-slug-target' => 'source']])
            ->add('slug', TextType::class, ['label' => 'Slug (URL)', 'attr' => ['data-slug-target' => 'slug']])
            ->add('category', EntityType::class, ['class' => Category::class, 'label' => 'Catégorie'])
            ->add('level', EnumType::class, ['class' => Level::class, 'label' => 'Niveau', 'choice_label' => fn (Level $l) => $l->label()])
            ->add('durationHours', IntegerType::class, ['label' => 'Durée (heures)'])
            ->add('summary', TextareaType::class, ['label' => 'Résumé', 'attr' => ['rows' => 2]])
            ->add('content', TextareaType::class, ['label' => 'Contenu (Markdown)', 'attr' => ['rows' => 12, 'class' => 'font-monospace']])
            // Upload obligatoire de la consigne : support de cours PDF
            ->add('supportUpload', FileType::class, [
                'label' => 'Support de cours (PDF, 10 Mo max)',
                'mapped' => false,
                'required' => false,
                'constraints' => [new File(maxSize: '10M', mimeTypes: ['application/pdf'], mimeTypesMessage: 'Seuls les fichiers PDF sont acceptés.', extensions: ['pdf'])],
                'attr' => ['accept' => '.pdf,application/pdf'],
            ])
            ->add('isPublished', CheckboxType::class, ['label' => 'Publié', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Course::class]);
    }
}
