<?php

namespace App\Form;

use App\Entity\Coach;
use App\Entity\Seance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SeanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class)
            ->add('dateHeure', DateTimeType::class, ['label' => 'Date et heure', 'widget' => 'single_text'])
            ->add('dureeMinutes', IntegerType::class, ['label' => 'Durée (minutes)', 'attr' => ['min' => 15, 'max' => 240]])
            ->add('salle', TextType::class)
            ->add('nbPlaces', IntegerType::class, ['label' => 'Nombre de places', 'attr' => ['min' => 1]])
            ->add('coach', EntityType::class, [
                'class' => Coach::class,
                'choice_label' => fn (Coach $c) => (string) $c,
                'placeholder' => 'Choisir un coach',
            ])
            ->add('save', SubmitType::class, ['label' => 'Enregistrer', 'attr' => ['class' => 'btn btn-primary']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Seance::class]);
    }
}
