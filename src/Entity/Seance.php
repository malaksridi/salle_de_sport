<?php

namespace App\Entity;

use App\Repository\SeanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SeanceRepository::class)]
class Seance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    private ?string $titre = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull(message: 'La date et heure sont obligatoires.')]
    private ?\DateTimeInterface $dateHeure = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La durée est obligatoire.')]
    #[Assert\Range(min: 15, max: 240, notInRangeMessage: 'La durée doit être entre {{ min }} et {{ max }} minutes.')]
    private ?int $dureeMinutes = 60;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'La salle est obligatoire.')]
    private ?string $salle = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Le nombre de places est obligatoire.')]
    #[Assert\Positive(message: 'Le nombre de places doit être positif.')]
    private ?int $nbPlaces = null;

    #[ORM\ManyToOne(inversedBy: 'seances')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Assert\NotNull(message: 'Choisissez un coach.')]
    private ?Coach $coach = null;

    /** @var Collection<int, Reservation> */
    #[ORM\OneToMany(mappedBy: 'seance', targetEntity: Reservation::class, cascade: ['remove'], orphanRemoval: true)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(?string $titre): static { $this->titre = $titre; return $this; }

    public function getDateHeure(): ?\DateTimeInterface { return $this->dateHeure; }
    public function setDateHeure(?\DateTimeInterface $dateHeure): static { $this->dateHeure = $dateHeure; return $this; }

    public function getDureeMinutes(): ?int { return $this->dureeMinutes; }
    public function setDureeMinutes(?int $dureeMinutes): static { $this->dureeMinutes = $dureeMinutes; return $this; }

    public function getSalle(): ?string { return $this->salle; }
    public function setSalle(?string $salle): static { $this->salle = $salle; return $this; }

    public function getNbPlaces(): ?int { return $this->nbPlaces; }
    public function setNbPlaces(?int $nbPlaces): static { $this->nbPlaces = $nbPlaces; return $this; }

    public function getCoach(): ?Coach { return $this->coach; }
    public function setCoach(?Coach $coach): static { $this->coach = $coach; return $this; }

    /** @return Collection<int, Reservation> */
    public function getReservations(): Collection { return $this->reservations; }

    public function getPlacesRestantes(): int
    {
        return max(0, (int) $this->nbPlaces - $this->reservations->count());
    }

    public function isComplete(): bool
    {
        return $this->getPlacesRestantes() === 0;
    }

    public function __toString(): string
    {
        return sprintf('%s — %s', $this->titre, $this->dateHeure?->format('d/m/Y H:i'));
    }
}
