<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\TicketType;
use App\Repository\EtatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    // La page d'accueil est maintenant sur l'adresse "/"
    #[Route('/', name: 'app_home')]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager,
        EtatRepository $etatRepository
    ): Response {
        // Ticket vide, qui sera rempli par le formulaire
        $ticket = new Ticket();
        $form = $this->createForm(TicketType::class, $ticket);

        // Lit la requête: remplit $ticket si le formulaire a été envoyé
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // on remplit nous-mêmes les champs
            $ticket->setDateOuverture(new \DateTimeImmutable());
            // On va chercher l'état "Nouveau" dans la base
            $ticket->setEtat($etatRepository->findOneBy(['nom' => 'Nouveau']));

            // Enregistrement en base
            $entityManager->persist($ticket);
            $entityManager->flush();

            // Message de confirmation pour le client
            $this->addFlash('success', 'Votre ticket a bien été enregistré.');

            // Redirection vers l'accueil 
            return $this->redirectToRoute('app_home');
        }

        return $this->render('home/index.html.twig', [
            'form' => $form,
        ]);
    }
}
