<?php

namespace App\Form;

use App\Entity\Etat;
use App\Entity\Ticket;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotNull;

// Formulaire du staff : il ne peut changer que l'état du ticket
class TicketEtatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('etat', EntityType::class, [
            'class' => Etat::class,
            'choice_label' => 'nom',
            'label' => 'Nouvel état',
            'constraints' => [new NotNull(message: 'Veuillez choisir un état.')],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ticket::class,
        ]);
    }
}
