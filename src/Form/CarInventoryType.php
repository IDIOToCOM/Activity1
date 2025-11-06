<?php

namespace App\Form;

use App\Entity\CarInventory;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CarInventoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Brand')
            ->add('Model')
            ->add('Type', ChoiceType::class, [
        'choices' => [
            'SUV' => 'SUV',
            'Sports Car' => 'Sports Car',
            'Sedan' => 'Sedan',
            'Hatchback' => 'Hatchback',
            'Truck' => 'Truck',
        ],
        'placeholder' => 'Select type',
        'attr' => ['class' => 'form-control']
    ])
            ->add('PricePerDay')
            ->add('Status', ChoiceType::class, [
                'choices'  => [
                    'Available' => 'Available',
                    'Rented' => 'Rented',
                ],
                'placeholder' => 'Select status',
                'attr' => ['class' => 'form-control']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CarInventory::class,
        ]);
    }
}
