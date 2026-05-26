<?php

namespace App\Form;

use App\Entity\Registration;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'First Name',
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Last Name',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email Address',
            ])
            ->add('phone', TelType::class, [
                'label' => 'Phone Number',
                'required' => false,
            ])
            ->add('organization', TextType::class, [
                'label' => 'Company / University',
                'required' => false,
            ])
            ->add('mealPreference', ChoiceType::class, [
                'label' => 'Meal Preference',
                'choices' => [
                    'Normal' => 'Normal',
                    'Vegetarian' => 'Vegetarian',
                    'Vegan' => 'Vegan',
                ],
            ])
            ->add('newsletterConsent', CheckboxType::class, [
                'label' => 'I would like to receive event updates and newsletter emails.',
                'required' => false,
            ])
            ->add('privacyConsent', CheckboxType::class, [
                'label' => 'I agree to the data protection policy.',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Registration::class,
        ]);
    }
}
