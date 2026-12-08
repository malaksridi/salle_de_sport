<?php

namespace App\Controller;

use App\Repository\AbonnementRepository;
use App\Repository\AdherentRepository;
use App\Repository\CoachRepository;
use App\Repository\ReservationRepository;
use App\Repository\SeanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Tableau de bord : statistiques de la salle et alertes d'expiration des abonnements.
 */
class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(
        AdherentRepository $adherentRepo,
        CoachRepository $coachRepo,
        AbonnementRepository $abonnementRepo,
        SeanceRepository $seanceRepo,
        ReservationRepository $reservationRepo,
    ): Response {
        $adherents = $adherentRepo->findAllWithAbonnement();

        $actifs = 0;
        $chiffreAffaires = 0.0;
        $expirantBientot = [];
        $limite = new \DateTime('+7 days');
        $aujourdhui = new \DateTime('today');

        foreach ($adherents as $a) {
            if (!$a->getAbonnement()) {
                continue;
            }
            $chiffreAffaires += (float) $a->getAbonnement()->getPrix();
            if ($a->isAbonnementActif()) {
                ++$actifs;
                if ($a->getDateFinAbonnement() <= $limite) {
                    $expirantBientot[] = $a;
                }
            }
        }

        $prochaines = $seanceRepo->findProchaines(5);
        $placesTotal = 0;
        $placesPrises = 0;
        foreach ($prochaines as $s) {
            $placesTotal += $s->getNbPlaces();
            $placesPrises += $s->getReservations()->count();
        }

        return $this->render('home/dashboard.html.twig', [
            'nbAdherents' => count($adherents),
            'nbActifs' => $actifs,
            'nbCoachs' => $coachRepo->count([]),
            'nbAbonnements' => $abonnementRepo->count([]),
            'nbSeances' => $seanceRepo->count([]),
            'nbReservations' => $reservationRepo->count([]),
            'chiffreAffaires' => $chiffreAffaires,
            'expirantBientot' => $expirantBientot,
            'prochaines' => $prochaines,
            'tauxRemplissage' => $placesTotal > 0 ? (int) round($placesPrises * 100 / $placesTotal) : 0,
            'aujourdhui' => $aujourdhui,
        ]);
    }
}
