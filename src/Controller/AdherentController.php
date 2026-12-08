<?php

namespace App\Controller;

use App\Entity\Adherent;
use App\Form\AdherentType;
use App\Repository\AdherentRepository;
use App\Entity\Abonnement;
use App\Service\FileUploader;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/adherent')]
#[IsGranted('ROLE_USER')]
class AdherentController extends AbstractController
{
    #[Route('', name: 'adherent_index', methods: ['GET'])]
    public function index(Request $request, AdherentRepository $repo): Response
    {
        // recherche par nom/prénom + filtre par type d'abonnement (paramètres GET)
        $q = trim((string) $request->query->get('q', ''));
        $type = (string) $request->query->get('type', '');

        return $this->render('adherent/index.html.twig', [
            'adherents' => $repo->search($q ?: null, $type ?: null),
            'q' => $q,
            'type' => $type,
            'types' => Abonnement::TYPES,
        ]);
    }

    #[Route('/nouveau', name: 'adherent_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $adherent = new Adherent();
        $form = $this->createForm(AdherentType::class, $adherent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePhoto($form, $adherent, $uploader);
            $em->persist($adherent);
            $em->flush();

            $this->addFlash('success', 'Adhérent ajouté avec succès.');

            return $this->redirectToRoute('adherent_show', ['id' => $adherent->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Nouvel adhérent',
            'retour' => $this->generateUrl('adherent_index'),
            'entity' => $adherent,
        ]);
    }

    #[Route('/{id}', name: 'adherent_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Adherent $adherent): Response
    {
        return $this->render('adherent/show.html.twig', ['adherent' => $adherent]);
    }

    #[Route('/{id}/modifier', name: 'adherent_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Adherent $adherent, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $form = $this->createForm(AdherentType::class, $adherent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePhoto($form, $adherent, $uploader);
            $em->flush();

            $this->addFlash('success', 'Adhérent modifié avec succès.');

            return $this->redirectToRoute('adherent_show', ['id' => $adherent->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Modifier l\'adhérent',
            'retour' => $this->generateUrl('adherent_index'),
            'entity' => $adherent,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'adherent_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Adherent $adherent, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        // suppression par POST + jeton CSRF (jamais par un simple lien GET)
        if ($this->isCsrfTokenValid('delete'.$adherent->getId(), $request->getPayload()->getString('_token'))) {
            $uploader->remove($adherent->getPhoto());
            $em->remove($adherent);
            $em->flush();
            $this->addFlash('success', 'Adhérent supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('adherent_index');
    }

    /** Enregistre la photo envoyée (si présente) et remplace l'ancienne. */
    private function handlePhoto(FormInterface $form, Adherent $adherent, FileUploader $uploader): void
    {
        $file = $form->get('photoFile')->getData();
        if ($file) {
            $uploader->remove($adherent->getPhoto());
            $adherent->setPhoto($uploader->upload($file));
        }
    }
}
