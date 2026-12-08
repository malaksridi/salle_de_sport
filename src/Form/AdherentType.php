<?php

namespace App\Form;

use App\Entity\Abonnement;
use App\Entity\Adherent;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class AdherentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class)
            ->add('prenom', TextType::class, ['label' => 'Prénom'])
            ->add('email', EmailType::class)
            ->add('telephone', TextType::class, ['label' => 'Téléphone', 'required' => false])
            ->add('dateNaissance', DateType::class, [
                'label' => 'Date de naissance', 'widget' => 'single_text', 'required' => false,
            ])
            ->add('dateInscription', DateType::class, [
                'label' => "Date d'inscription", 'widget' => 'single_text',
            ])
            ->add('abonnement', EntityType::class, [
                'class' => Abonnement::class,
                'choice_label' => fn (Abonnement $a) => sprintf('%s — %s DT', $a, $a->getPrix()),
                'placeholder' => 'Aucun abonnement',
                'required' => false,
            ])
            ->add('dateDebutAbonnement', DateType::class, [
                'label' => "Début de l'abonnement", 'widget' => 'single_text', 'required' => false,
            ])
            ->add('photoFile', FileType::class, [
                'label' => 'Photo (JPG, PNG ou WebP, 2 Mo max)',
                'mapped' => false,
                'required' => false,
                'constraints' => [new File(
                    maxSize: '2M',
                    mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                    mimeTypesMessage: 'Choisissez une image JPG, PNG ou WebP.',
                )],
            ])
            ->add('save', SubmitType::class, ['label' => 'Enregistrer', 'attr' => ['class' => 'btn btn-primary']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Adherent::class]);
    }
}
