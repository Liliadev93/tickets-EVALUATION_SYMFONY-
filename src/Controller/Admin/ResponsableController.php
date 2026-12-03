<?php

namespace App\Controller\Admin;

use App\Entity\Responsable;
use App\Form\ResponsableType;
use App\Repository\ResponsableRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Back office : gestion des responsables (réservé à l'admin)
#[Route('/admin/responsable')]
class ResponsableController extends AbstractController
{
    // Liste
    #[Route(name: 'app_admin_responsable_index', methods: ['GET'])]
    public function index(ResponsableRepository $responsableRepository): Response
    {
        return $this->render('admin/responsable/index.html.twig', [
            'responsables' => $responsableRepository->findAll(),
        ]);
    }

    // Création
    #[Route('/new', name: 'app_admin_responsable_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $responsable = new Responsable();
        $form = $this->createForm(ResponsableType::class, $responsable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($responsable);
            $entityManager->flush();

            $this->addFlash('success', 'Le responsable a bien été créé.');

            return $this->redirectToRoute('app_admin_responsable_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/responsable/new.html.twig', [
            'responsable' => $responsable,
            'form' => $form,
        ]);
    }

    // Détail
    #[Route('/{id}', name: 'app_admin_responsable_show', methods: ['GET'])]
    public function show(Responsable $responsable): Response
    {
        return $this->render('admin/responsable/show.html.twig', [
            'responsable' => $responsable,
        ]);
    }

    // Modification
    #[Route('/{id}/edit', name: 'app_admin_responsable_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Responsable $responsable, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ResponsableType::class, $responsable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le responsable a bien été modifié.');

            return $this->redirectToRoute('app_admin_responsable_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/responsable/edit.html.twig', [
            'responsable' => $responsable,
            'form' => $form,
        ]);
    }

    // Suppression
    #[Route('/{id}', name: 'app_admin_responsable_delete', methods: ['POST'])]
    public function delete(Request $request, Responsable $responsable, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $responsable->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($responsable);
                $entityManager->flush();

                $this->addFlash('success', 'Le responsable a bien été supprimé.');
            } catch (ForeignKeyConstraintViolationException $e) {
                // Le responsable est affecté à au moins un ticket
                $this->addFlash('danger', 'Impossible de supprimer ce responsable : il est affecté à des tickets.');
            }
        }

        return $this->redirectToRoute('app_admin_responsable_index', [], Response::HTTP_SEE_OTHER);
    }
}
