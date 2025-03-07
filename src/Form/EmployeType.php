<?php

namespace App\Form;

use App\Entity\Employe;
use App\Entity\Service;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom')
            ->add('nom')
            ->add('dt_naissance', null, [
                'widget' => 'single_text'
            ])
            ->add('telephone')
            ->add('email')
            ->add('adresse')
            ->add('poste', ChoiceType::class, [
                'choices' => [
                    'Secrétaire' => 'secretaire',
                    'Commercial' => 'commercial',
                    'Chef de projet' => 'chef_de_projet',
                    'Développeur' => 'developpeur',
                    'Administrateur réseau' => 'administrateur_reseau',
                    'Chef de service' => 'chef_de_service',
                    'DRH' => 'drh'
                ],
                'placeholder' => 'Choisir un poste',
                'attr' => ['class' => 'form-control']
            ])
            ->add('poste')
            ->add('salaire' , MoneyType::class , [ 'currency' => 'EUR' ] )
            ->add('isactive')
            ->add('service', EntityType::class, [
                  'class' => Service::class,
                  'choice_label' => 'nom'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employe::class,
        ]);
    }
}
