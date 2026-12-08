<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Form\SeanceType;
use App\Repository\SeanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/seance')]
#[IsGranted('ROLE_USER')]
class SeanceController extends AbstractController
{
    #[Route('', name: 'seance_index', methods: ['GET'])]
    public function index(Request $request, SeanceRepository $repo): Response
    {
        $q = trim((string) $request->query->get('q', ''));
        $jour = (string) $request->query->get('jour', '');

        return $this->render('seance/index.html.twig', [
            'seances' => $repo->search($q ?: null, $jour ?: null),
            'q' => $q,
            'jour' => $jour,
        ]);
    }

    #[Route('/nouveau', name: 'seance_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $seance = new Seance();
        $form = $this->createForm(SeanceType::class, $seance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($seance);
            $em->flush();

            $this->addFlash('success', 'Séance ajouté avec succès.');

            return $this->redirectToRoute('seance_show', ['id' => $seance->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Nouvelle séance',
            'retour' => $this->generateUrl('seance_index'),
            'entity' => $seance,
        ]);
    }

    #[Route('/{id}', name: 'seance_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Seance $seance): Response
    {
        return $this->render('seance/show.html.twig', ['seance' => $seance]);
    }

    #[Route('/{id}/modifier', name: 'seance_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Seance $seance, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SeanceType::class, $seance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Séance modifié avec succès.');

            return $this->redirectToRoute('seance_show', ['id' => $seance->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Modifier la séance',
            'retour' => $this->generateUrl('seance_index'),
            'entity' => $seance,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'seance_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Seance $seance, EntityManagerInterface $em): Response
    {
        // suppression par POST + jeton CSRF (jamais par un simple lien GET)
        if ($this->isCsrfTokenValid('delete'.$seance->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($seance);
            $em->flush();
            $this->addFlash('success', 'Séance supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('seance_index');
    }
}
