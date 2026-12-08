<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * Inscription d'un adhérent à une séance (table de liaison enrichie).
 */
#[ORM\Entity(repositoryClass: ReservationRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_adherent_seance', columns: ['adherent_id', 'seance_id'])]
#[UniqueEntity(fields: ['adherent', 'seance'], message: 'Cet adhérent est déjà inscrit à cette séance.', errorPath: 'seance')]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Choisissez un adhérent.')]
    private ?Adherent $adherent = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Choisissez une séance.')]
    private ?Seance $seance = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateReservation;

    public function __construct()
    {
        $this->dateReservation = new \DateTime();
    }

    /** Règles métier appliquées uniquement à la création d'une inscription. */
    #[Assert\Callback]
    public function validateRegles(ExecutionContextInterface $context): void
    {
        if ($this->id !== null || $this->seance === null || $this->adherent === null) {
            return;
        }
        if ($this->seance->isComplete()) {
            $context->buildViolation('Cette séance est complète.')->atPath('seance')->addViolation();
        }
        if (!$this->adherent->isAbonnementActif()) {
            $context->buildViolation("Cet adhérent n'a pas d'abonnement actif.")->atPath('adherent')->addViolation();
        }
    }

    public function getId(): ?int { return $this->id; }

    public function getAdherent(): ?Adherent { return $this->adherent; }
    public function setAdherent(?Adherent $adherent): static { $this->adherent = $adherent; return $this; }

    public function getSeance(): ?Seance { return $this->seance; }
    public function setSeance(?Seance $seance): static { $this->seance = $seance; return $this; }

    public function getDateReservation(): ?\DateTimeInterface { return $this->dateReservation; }
    public function setDateReservation(?\DateTimeInterface $d): static { $this->dateReservation = $d; return $this; }
}
