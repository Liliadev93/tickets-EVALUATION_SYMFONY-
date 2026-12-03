<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Ticket;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Formulaire du client : e-mail (si personne n'est connecté), description et catégorie
class TicketClientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Le champ e-mail n'est ajouté que si l'option "avec_email" est vraie
        if ($options['avec_email']) {
            $builder->add('auteur', EmailType::class, [
                'label' => 'Votre adresse e-mail',
                'attr' => ['class' => 'form-control'],
            ]);
        }

        $builder
            ->add('description', TextareaType::class, [
                'attr' => ['class' => 'form-control', 'rows' => 6],
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir une catégorie',
                'attr' => ['class' => 'form-select'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // Ce formulaire remplit un objet Ticket
        // Par défaut, le champ e-mail est affiché
        $resolver->setDefaults([
            'data_class' => Ticket::class,
            'avec_email' => true,
        ]);
    }
}
