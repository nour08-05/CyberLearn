<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, ['label' => 'Adresse e-mail', 'attr' => ['autocomplete' => 'email', 'placeholder' => 'vous@exemple.com']])
            ->add('pseudo', TextType::class, ['label' => 'Pseudo (visible au classement)', 'attr' => ['placeholder' => 'n3o_h4ck3r', 'autocomplete' => 'nickname']])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'invalid_message' => 'Les deux mots de passe ne correspondent pas.',
                'first_options' => ['label' => 'Mot de passe', 'attr' => ['autocomplete' => 'new-password', 'data-controller' => 'password-strength', 'data-action' => 'input->password-strength#check']],
                'second_options' => ['label' => 'Confirmation', 'attr' => ['autocomplete' => 'new-password']],
                'constraints' => [
                    new Assert\NotBlank(message: 'Choisissez un mot de passe.'),
                    new Assert\Length(min: 12, max: 4096, minMessage: '12 caractères minimum.'),
                    new Assert\Regex(pattern: '/(?=.*[A-Za-z])(?=.*\d)/', message: 'Au moins une lettre et un chiffre.'),
                    new Assert\NotCompromisedPassword(message: 'Ce mot de passe apparaît dans des fuites de données connues.', skipOnError: true),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'label' => "J'accepte la charte d'utilisation (pas d'attaque contre la plateforme elle-même)",
                'constraints' => [new Assert\IsTrue(message: 'Vous devez accepter la charte.')],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class]);
    }
}
