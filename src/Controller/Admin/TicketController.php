<?php

namespace App\Controller\Admin;

use App\Entity\Ticket;
use App\Form\TicketType;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Back office : gestion des tickets (réservé à l'admin)
#[Route('/admin/ticket')]
class TicketController extends AbstractController
{
    // Liste, les plus récents en premier
    #[Route(name: 'app_admin_ticket_index', methods: ['GET'])]
    public function index(TicketRepository $ticketRepository): Response
    {
        return $this->render('admin/ticket/index.html.twig', [
            'tickets' => $ticketRepository->findBy([], ['dateOuverture' => 'DESC']),
        ]);
    }

    // Création
    #[Route('/new', name: 'app_admin_ticket_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ticket = new Ticket();
        // La date d'ouverture est pré-remplie avec la date du jour
        $ticket->setDateOuverture(new \DateTimeImmutable());

        $form = $this->createForm(TicketType::class, $ticket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash('success', 'Le ticket a bien été créé.');

            return $this->redirectToRoute('app_admin_ticket_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/ticket/new.html.twig', [
            'ticket' => $ticket,
            'form' => $form,
        ]);
    }

    // Détail
    #[Route('/{id}', name: 'app_admin_ticket_show', methods: ['GET'])]
    public function show(Ticket $ticket): Response
    {
        return $this->render('admin/ticket/show.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    // Modification
    #[Route('/{id}/edit', name: 'app_admin_ticket_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TicketType::class, $ticket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le ticket a bien été modifié.');

            return $this->redirectToRoute('app_admin_ticket_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/ticket/edit.html.twig', [
            'ticket' => $ticket,
            'form' => $form,
        ]);
    }

    // Suppression
    #[Route('/{id}', name: 'app_admin_ticket_delete', methods: ['POST'])]
    public function delete(Request $request, Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $ticket->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($ticket);
            $entityManager->flush();

            $this->addFlash('success', 'Le ticket a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_ticket_index', [], Response::HTTP_SEE_OTHER);
    }
}
