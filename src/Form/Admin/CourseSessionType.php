<?php

namespace App\Form\Admin;

use App\Entity\CourseSession;
use App\Enum\SessionMode;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CourseSessionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startAt', DateTimeType::class, ['label' => 'Début', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('endAt', DateTimeType::class, ['label' => 'Fin', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('capacity', IntegerType::class, ['label' => 'Places'])
            ->add('mode', EnumType::class, ['class' => SessionMode::class, 'choice_label' => fn (SessionMode $m) => $m->label()])
            ->add('location', TextType::class, ['label' => 'Lieu / lien', 'required' => false])
            ->add('trainer', TextType::class, ['label' => 'Formateur', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => CourseSession::class]);
    }
}
