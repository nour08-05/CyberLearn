<?php

namespace App\Form\Admin;

use App\Entity\Badge;
use App\Entity\Category;
use App\Enum\BadgeRule;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class BadgeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Nom'])
            ->add('description', TextType::class)
            ->add('icon', TextType::class, ['label' => 'Icône (si pas d\'image)', 'help' => 'Bootstrap Icons : award, trophy, fire, lightning, star...'])
            ->add('imageUpload', FileType::class, [
                'label' => 'Image (PNG, JPG ou WebP, 500 Ko max)',
                'mapped' => false,
                'required' => false,
                'constraints' => [new Image(maxSize: '500k', mimeTypes: ['image/png', 'image/jpeg', 'image/webp'], maxWidth: 1024, maxHeight: 1024)],
            ])
            ->add('ruleType', EnumType::class, ['class' => BadgeRule::class, 'label' => "Règle d'obtention", 'choice_label' => fn (BadgeRule $r) => $r->label()])
            ->add('threshold', IntegerType::class, ['label' => 'Seuil'])
            ->add('category', EntityType::class, ['class' => Category::class, 'required' => false, 'placeholder' => '— toutes —', 'label' => 'Catégorie (règle par catégorie)']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Badge::class]);
    }
}
