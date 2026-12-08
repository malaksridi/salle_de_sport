<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reservation')]
#[IsGranted('ROLE_USER')]
class ReservationController extends AbstractController
{
    #[Route('', name: 'reservation_index', methods: ['GET'])]
    public function index(Request $request, ReservationRepository $repo): Response
    {
        return $this->render('reservation/index.html.twig', [
            'reservations' => $repo->findAllWithRelations(),
        ]);
    }

    #[Route('/nouveau', name: 'reservation_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($reservation);
            $em->flush();

            $this->addFlash('success', 'Inscription ajouté avec succès.');

            return $this->redirectToRoute('reservation_index');
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Inscrire un adhérent à une séance',
            'retour' => $this->generateUrl('reservation_index'),
            'entity' => $reservation,
        ]);
    }

    #[Route('/{id}/modifier', name: 'reservation_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Reservation $reservation, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Inscription modifié avec succès.');

            return $this->redirectToRoute('reservation_index');
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Modifier l\'inscription',
            'retour' => $this->generateUrl('reservation_index'),
            'entity' => $reservation,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'reservation_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Reservation $reservation, EntityManagerInterface $em): Response
    {
        // suppression par POST + jeton CSRF (jamais par un simple lien GET)
        if ($this->isCsrfTokenValid('delete'.$reservation->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($reservation);
            $em->flush();
            $this->addFlash('success', 'Inscription supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('reservation_index');
    }
}
