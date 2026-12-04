<?php

namespace App\Form\Admin;

use App\Entity\Category;
use App\Entity\Challenge;
use App\Entity\Course;
use App\Enum\ChallengeStatus;
use App\Enum\Difficulty;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ChallengeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isNew = $options['is_new'];
        $builder
            ->add('title', TextType::class, ['label' => 'Titre', 'attr' => ['data-slug-target' => 'source']])
            ->add('slug', TextType::class, ['label' => 'Slug (URL)', 'attr' => ['data-slug-target' => 'slug']])
            ->add('category', EntityType::class, ['class' => Category::class, 'label' => 'Catégorie'])
            ->add('course', EntityType::class, ['class' => Course::class, 'label' => 'Cours lié (progression)', 'required' => false, 'placeholder' => '— aucun —'])
            ->add('difficulty', EnumType::class, ['class' => Difficulty::class, 'label' => 'Difficulté', 'choice_label' => fn (Difficulty $d) => $d->label()])
            ->add('points', IntegerType::class, ['label' => 'Points'])
            ->add('status', EnumType::class, ['class' => ChallengeStatus::class, 'label' => 'Statut', 'choice_label' => fn (ChallengeStatus $s) => $s->label()])
            ->add('statement', TextareaType::class, ['label' => 'Énoncé (Markdown)', 'attr' => ['rows' => 10, 'class' => 'font-monospace']])
            // Le flag n'est jamais réaffiché : seul son HMAC est stocké.
            ->add('plainFlag', TextType::class, [
                'label' => $isNew ? 'Flag' : 'Nouveau flag (laisser vide pour conserver l\'actuel)',
                'mapped' => false,
                'required' => $isNew,
                'attr' => ['placeholder' => 'CYBER{...}', 'autocomplete' => 'off'],
                'constraints' => array_filter([
                    $isNew ? new Assert\NotBlank(message: 'Le flag est obligatoire.') : null,
                    new Assert\Regex(pattern: '/^CYBER\{[^\s{}]{3,180}\}$/', message: 'Format attendu : CYBER{...} sans espace.'),
                ]),
            ])
            ->add('attachmentUpload', FileType::class, [
                'label' => 'Fichier du défi (ZIP, TXT, PNG, JPG, PDF, PCAP — 20 Mo max)',
                'mapped' => false,
                'required' => false,
                'constraints' => [new Assert\File(
                    maxSize: '20M',
                    extensions: ['zip', 'txt', 'png', 'jpg', 'jpeg', 'pdf', 'pcap', 'log', 'csv'],
                    extensionsMessage: 'Extension non autorisée.',
                )],
            ])
            ->add('hints', CollectionType::class, [
                'label' => 'Indices (3 max)',
                'entry_type' => HintType::class,
                'entry_options' => ['label' => false],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Challenge::class, 'is_new' => false]);
    }
}
