<?php

namespace App\Controller;

use App\Entity\Coach;
use App\Form\CoachType;
use App\Repository\CoachRepository;
use App\Service\FileUploader;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/coach')]
#[IsGranted('ROLE_USER')]
class CoachController extends AbstractController
{
    #[Route('', name: 'coach_index', methods: ['GET'])]
    public function index(Request $request, CoachRepository $repo): Response
    {
        $q = trim((string) $request->query->get('q', ''));

        return $this->render('coach/index.html.twig', [
            'coachs' => $repo->search($q ?: null),
            'q' => $q,
        ]);
    }

    #[Route('/nouveau', name: 'coach_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $coach = new Coach();
        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePhoto($form, $coach, $uploader);
            $em->persist($coach);
            $em->flush();

            $this->addFlash('success', 'Coach ajouté avec succès.');

            return $this->redirectToRoute('coach_show', ['id' => $coach->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Nouveau coach',
            'retour' => $this->generateUrl('coach_index'),
            'entity' => $coach,
        ]);
    }

    #[Route('/{id}', name: 'coach_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Coach $coach): Response
    {
        return $this->render('coach/show.html.twig', ['coach' => $coach]);
    }

    #[Route('/{id}/modifier', name: 'coach_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Coach $coach, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePhoto($form, $coach, $uploader);
            $em->flush();

            $this->addFlash('success', 'Coach modifié avec succès.');

            return $this->redirectToRoute('coach_show', ['id' => $coach->getId()]);
        }

        return $this->render('crud/form.html.twig', [
            'form' => $form,
            'titre' => 'Modifier le coach',
            'retour' => $this->generateUrl('coach_index'),
            'entity' => $coach,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'coach_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Coach $coach, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        // suppression par POST + jeton CSRF (jamais par un simple lien GET)
        if ($this->isCsrfTokenValid('delete'.$coach->getId(), $request->getPayload()->getString('_token'))) {
            $uploader->remove($coach->getPhoto());
            $em->remove($coach);
            $em->flush();
            $this->addFlash('success', 'Coach supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('coach_index');
    }

    /** Enregistre la photo envoyée (si présente) et remplace l'ancienne. */
    private function handlePhoto(FormInterface $form, Coach $coach, FileUploader $uploader): void
    {
        $file = $form->get('photoFile')->getData();
        if ($file) {
            $uploader->remove($coach->getPhoto());
            $coach->setPhoto($uploader->upload($file));
        }
    }
}
