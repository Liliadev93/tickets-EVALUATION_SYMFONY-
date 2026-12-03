<?php

namespace App\Controller\Staff;

use App\Entity\Ticket;
use App\Form\TicketEtatType;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Espace staff : toutes les adresses commencent par /staff (voir access_control)
#[Route('/staff/ticket', name: 'app_staff_ticket_')]
class TicketController extends AbstractController
{
    // Liste des tickets, les plus récents en premier
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(TicketRepository $ticketRepository): Response
    {
        return $this->render('staff/ticket/index.html.twig', [
            'tickets' => $ticketRepository->findBy([], ['dateOuverture' => 'DESC']),
        ]);
    }

    // Détail d'un ticket + formulaire pour changer son état
    #[Route('/{id}', name: 'show', methods: ['GET', 'POST'])]
    public function show(Ticket $ticket, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TicketEtatType::class, $ticket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($ticket->getEtat()->getNom() === 'Fermé') {
                // Ticket fermé : on enregistre la date de clôture (si elle n'existe pas déjà)
                if ($ticket->getDateCloture() === null) {
                    $ticket->setDateCloture(new \DateTimeImmutable());
                }
            } else {
                // Ticket rouvert ou en cours : pas de date de clôture
                $ticket->setDateCloture(null);
            }

            $entityManager->flush();

            $this->addFlash('success', 'L\'état du ticket a bien été modifié.');

            return $this->redirectToRoute('app_staff_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->render('staff/ticket/show.html.twig', [
            'ticket' => $ticket,
            'form' => $form,
        ]);
    }
}
