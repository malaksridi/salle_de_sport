<?php

namespace App\Entity;

use App\Repository\AdherentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: AdherentRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Un adhérent avec cet email existe déjà.')]
class Adherent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank(message: "L'email est obligatoire.")]
    #[Assert\Email(message: "Cet email n'est pas valide.")]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Regex(pattern: '/^[0-9 +]{8,15}$/', message: 'Téléphone invalide (8 à 15 chiffres).')]
    private ?string $telephone = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\LessThan('today', message: 'La date de naissance doit être dans le passé.')]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: "La date d'inscription est obligatoire.")]
    private ?\DateTimeInterface $dateInscription = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateDebutAbonnement = null;

    // Nom du fichier image (type string), stocké dans public/uploads
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\ManyToOne(inversedBy: 'adherents')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Abonnement $abonnement = null;

    /** @var Collection<int, Reservation> */
    #[ORM\OneToMany(mappedBy: 'adherent', targetEntity: Reservation::class, cascade: ['remove'], orphanRemoval: true)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
        $this->dateInscription = new \DateTime('today');
    }

    #[Assert\Callback]
    public function validateAbonnement(ExecutionContextInterface $context): void
    {
        if ($this->abonnement !== null && $this->dateDebutAbonnement === null) {
            $context->buildViolation("Indiquez la date de début de l'abonnement.")
                ->atPath('dateDebutAbonnement')
                ->addViolation();
        }
    }

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(?string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getNomComplet(): string { return trim($this->prenom.' '.$this->nom); }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): static { $this->email = $email; return $this; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): static { $this->telephone = $telephone; return $this; }

    public function getDateNaissance(): ?\DateTimeInterface { return $this->dateNaissance; }
    public function setDateNaissance(?\DateTimeInterface $d): static { $this->dateNaissance = $d; return $this; }

    public function getDateInscription(): ?\DateTimeInterface { return $this->dateInscription; }
    public function setDateInscription(?\DateTimeInterface $d): static { $this->dateInscription = $d; return $this; }

    public function getDateDebutAbonnement(): ?\DateTimeInterface { return $this->dateDebutAbonnement; }
    public function setDateDebutAbonnement(?\DateTimeInterface $d): static { $this->dateDebutAbonnement = $d; return $this; }

    public function getPhoto(): ?string { return $this->photo; }
    public function setPhoto(?string $photo): static { $this->photo = $photo; return $this; }

    public function getAbonnement(): ?Abonnement { return $this->abonnement; }
    public function setAbonnement(?Abonnement $abonnement): static { $this->abonnement = $abonnement; return $this; }

    /** @return Collection<int, Reservation> */
    public function getReservations(): Collection { return $this->reservations; }

    /** Date de fin = début + durée (en mois) de la formule. */
    public function getDateFinAbonnement(): ?\DateTimeInterface
    {
        if ($this->abonnement === null || $this->dateDebutAbonnement === null) {
            return null;
        }

        return \DateTime::createFromInterface($this->dateDebutAbonnement)
            ->modify('+'.$this->abonnement->getDureeMois().' months');
    }

    public function isAbonnementActif(): bool
    {
        $fin = $this->getDateFinAbonnement();

        return $fin !== null && $fin >= new \DateTime('today');
    }

    public function __toString(): string
    {
        return $this->getNomComplet();
    }
}
