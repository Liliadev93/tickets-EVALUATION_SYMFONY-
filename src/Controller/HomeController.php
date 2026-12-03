<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\TicketClientType;
use App\Repository\EtatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    // Page d'accueil publique : formulaire de déclaration d'un ticket
    #[Route('/', name: 'app_home')]
    public function index(Request $request, EntityManagerInterface $entityManager, EtatRepository $etatRepository): Response
    {
        // Utilisateur connecté (vide si personne n'est connecté)
        $user = $this->getUser();

        $ticket = new Ticket();

        // Si quelqu'un est connecté, son e-mail devient l'auteur du ticket
        if ($user) {
            $ticket->setAuteur($user->getUserIdentifier());
        }

        // On affiche le champ e-mail seulement si personne n'est connecté
        $form = $this->createForm(TicketClientType::class, $ticket, [
            'avec_email' => $user === null,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Champs remplis automatiquement : date du jour et état "Nouveau"
            $ticket->setDateOuverture(new \DateTimeImmutable());
            $ticket->setEtat($etatRepository->findOneBy(['nom' => 'Nouveau']));

            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash('success', 'Votre ticket a bien été enregistré.');

            return $this->redirectToRoute('app_home');
        }

        return $this->render('home/index.html.twig', [
            'form' => $form,
        ]);
    }
}
