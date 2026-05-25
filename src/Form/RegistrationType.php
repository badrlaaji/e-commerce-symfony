<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Full Name',
                'attr'  => ['placeholder' => 'Enter your full name', 'class' => 'form-control'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email address',
                'attr'  => ['placeholder' => 'Enter your email', 'class' => 'form-control'],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type'          => PasswordType::class,
                'mapped'        => false,
                'first_options' => [
                    'label' => 'Password',
                    'attr'  => ['placeholder' => 'Create a password', 'class' => 'form-control'],
                ],
                'second_options' => [
                    'label' => 'Confirm Password',
                    'attr'  => ['placeholder' => 'Confirm your password', 'class' => 'form-control'],
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class]);
    }
}
