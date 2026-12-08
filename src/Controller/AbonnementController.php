<?php

namespace App\Controller;

use App\Entity\Abonnement;
use App\Form\AbonnementType;
use App\Repository\AbonnementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/abonnement')]
#[IsGranted('ROLE_USER')]
class AbonnementController extends AbstractController
{
    #[Route('', name: 'abonnement_index', methods: ['GET'])]
    public function index(Request $request, AbonnementRepository $repo): Response
    {
        return $this->render('abonnement/index.html.twig', [
            'abonnements' => $repo->findBy([], ['prix' => 'ASC']),
        ]);
    }

    #[Route('/nouveau', name: 'abonnement_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $abonnement = new Abonnement();
        $form = $this->createForm(AbonnementType::class, $abonnement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($abonnement);
            $em->flush();

            $this->addFlash('success', 'Abonnement ajouté avec succès.');

            return $this->redirectToRoute('abonnement_show', ['id' => $abonnement->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Nouvel abonnement',
            'retour' => $this->generateUrl('abonnement_index'),
            'entity' => $abonnement,
        ]);
    }

    #[Route('/{id}', name: 'abonnement_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Abonnement $abonnement): Response
    {
        return $this->render('abonnement/show.html.twig', ['abonnement' => $abonnement]);
    }

    #[Route('/{id}/modifier', name: 'abonnement_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Abonnement $abonnement, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AbonnementType::class, $abonnement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Abonnement modifié avec succès.');

            return $this->redirectToRoute('abonnement_show', ['id' => $abonnement->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Modifier l\'abonnement',
            'retour' => $this->generateUrl('abonnement_index'),
            'entity' => $abonnement,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'abonnement_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Abonnement $abonnement, EntityManagerInterface $em): Response
    {
        // suppression par POST + jeton CSRF (jamais par un simple lien GET)
        if ($this->isCsrfTokenValid('delete'.$abonnement->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($abonnement);
            $em->flush();
            $this->addFlash('success', 'Abonnement supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('abonnement_index');
    }
}
