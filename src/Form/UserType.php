<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Adresse électronique',
                'attr' => [
                    'placeholder' => 'Adresse email valide'
                ]
            ])
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class,
            'invalid_message' => 'Le mot de passe et la confirmation doivent être identiques.',
                'label' => 'Mot de passe',
                'required' => true,
                'first_options'  => [
                    'label' => 'Mot de passe',
                    'attr'=> [
                        'placeholder' => 'Mot de passe'
                    ]
                ],
                'second_options' => [
                    'label' => 'Confirmez votre mot de passe',
                    'attr'=> [
                        'placeholder' => 'Confirmez mot de passe'
                    ]
                ]
            ])
            ->add('firstname')
            ->add('lastname')
            ->add('birthday')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
