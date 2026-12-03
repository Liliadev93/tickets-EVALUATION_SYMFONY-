<?php

namespace App\Controller\Admin;

use App\Entity\Etat;
use App\Form\EtatType;
use App\Repository\EtatRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Back office : gestion des états (réservé à l'admin)
#[Route('/admin/etat')]
class EtatController extends AbstractController
{
    // Liste
    #[Route(name: 'app_admin_etat_index', methods: ['GET'])]
    public function index(EtatRepository $etatRepository): Response
    {
        return $this->render('admin/etat/index.html.twig', [
            'etats' => $etatRepository->findAll(),
        ]);
    }

    // Création
    #[Route('/new', name: 'app_admin_etat_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $etat = new Etat();
        $form = $this->createForm(EtatType::class, $etat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($etat);
            $entityManager->flush();

            $this->addFlash('success', 'L\'état a bien été créé.');

            return $this->redirectToRoute('app_admin_etat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/etat/new.html.twig', [
            'etat' => $etat,
            'form' => $form,
        ]);
    }

    // Détail
    #[Route('/{id}', name: 'app_admin_etat_show', methods: ['GET'])]
    public function show(Etat $etat): Response
    {
        return $this->render('admin/etat/show.html.twig', [
            'etat' => $etat,
        ]);
    }

    // Modification
    #[Route('/{id}/edit', name: 'app_admin_etat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Etat $etat, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EtatType::class, $etat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'L\'état a bien été modifié.');

            return $this->redirectToRoute('app_admin_etat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/etat/edit.html.twig', [
            'etat' => $etat,
            'form' => $form,
        ]);
    }

    // Suppression
    #[Route('/{id}', name: 'app_admin_etat_delete', methods: ['POST'])]
    public function delete(Request $request, Etat $etat, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $etat->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($etat);
                $entityManager->flush();

                $this->addFlash('success', 'L\'état a bien été supprimé.');
            } catch (ForeignKeyConstraintViolationException $e) {
                // L'état est utilisé par au moins un ticket
                $this->addFlash('danger', 'Impossible de supprimer cet état : il est utilisé par des tickets.');
            }
        }

        return $this->redirectToRoute('app_admin_etat_index', [], Response::HTTP_SEE_OTHER);
    }
}
