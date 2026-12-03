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

        // Si quelqu'un est connecté, son email devient l'auteur du ticket
        if ($user) {
            $ticket->setAuteur($user->getUserIdentifier());
        }

        // Cchamp email visible seulement si personne n'est connecté
        $form = $this->createForm(TicketClientType::class, $ticket, [
            'avec_email' => $user === null,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // L'état "Nouveau" doit exister (l'admin pourrait l'avoir supprimé ou renommé)
            $etatNouveau = $etatRepository->findOneBy(['nom' => 'Nouveau']);

            if ($etatNouveau === null) {
                $this->addFlash('danger', 'Votre ticket n\'a pas pu être enregistré : l\'état "Nouveau" est introuvable.');

                return $this->redirectToRoute('app_home');
            }

            // Champs remplis automatiquement : date du jour et état "Nouveau"
            $ticket->setDateOuverture(new \DateTimeImmutable());
            $ticket->setEtat($etatNouveau);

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
