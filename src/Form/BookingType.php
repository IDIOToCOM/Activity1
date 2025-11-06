<?php

namespace App\Form;

use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use App\Entity\Booking;
use App\Entity\CarInventory;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('pickupLocation')
            ->add('dropoffLocation')
            ->add('pickupDate', DateType::class, ['widget' => 'single_text'])
            ->add('returnDate', DateType::class, ['widget' => 'single_text'])
            ->add('pickupTime', TimeType::class, ['widget' => 'single_text'])
            ->add('returnTime', TimeType::class, ['widget' => 'single_text'])
            ->add('car', EntityType::class, [
                'class' => CarInventory::class,
                'choice_label' => 'id',
            ])
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Booking::class,
        ]);
    }
}
