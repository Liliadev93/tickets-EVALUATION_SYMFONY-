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
        $ticket = new Ticket();
        $form = $this->createForm(TicketClientType::class, $ticket);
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
