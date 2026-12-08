<?php

namespace App\Form;

use App\Entity\Adherent;
use App\Entity\Reservation;
use App\Entity\Seance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('adherent', EntityType::class, [
                'class' => Adherent::class,
                'choice_label' => fn (Adherent $a) => (string) $a,
                'placeholder' => 'Choisir un adhérent',
            ])
            ->add('seance', EntityType::class, [
                'class' => Seance::class,
                'choice_label' => fn (Seance $s) => sprintf('%s (%d place(s) restante(s))', $s, $s->getPlacesRestantes()),
                'placeholder' => 'Choisir une séance',
            ])
            ->add('save', SubmitType::class, ['label' => 'Inscrire', 'attr' => ['class' => 'btn btn-primary']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Reservation::class]);
    }
}
