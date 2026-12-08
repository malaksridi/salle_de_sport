<?php

namespace App\Entity;

use App\Repository\AbonnementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AbonnementRepository::class)]
class Abonnement
{
    /** valeur stockée => libellé affiché */
    public const TYPES = [
        'mensuel' => 'Mensuel',
        'trimestriel' => 'Trimestriel',
        'annuel' => 'Annuel',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom de la formule est obligatoire.')]
    private ?string $libelle = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['mensuel', 'trimestriel', 'annuel'], message: "Type d'abonnement invalide.")]
    private ?string $type = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 8, scale: 2)]
    #[Assert\NotBlank(message: 'Le prix est obligatoire.')]
    #[Assert\Positive(message: 'Le prix doit être positif.')]
    private ?string $prix = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'La durée est obligatoire.')]
    #[Assert\Positive(message: 'La durée doit être positive.')]
    private ?int $dureeMois = null;

    /** @var Collection<int, Adherent> */
    #[ORM\OneToMany(mappedBy: 'abonnement', targetEntity: Adherent::class)]
    private Collection $adherents;

    public function __construct()
    {
        $this->adherents = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getLibelle(): ?string { return $this->libelle; }
    public function setLibelle(?string $libelle): static { $this->libelle = $libelle; return $this; }

    public function getType(): ?string { return $this->type; }
    public function setType(?string $type): static { $this->type = $type; return $this; }
    public function getTypeLibelle(): string { return self::TYPES[$this->type] ?? (string) $this->type; }

    public function getPrix(): ?string { return $this->prix; }
    public function setPrix(string|float|null $prix): static { $this->prix = $prix === null ? null : (string) $prix; return $this; }

    public function getDureeMois(): ?int { return $this->dureeMois; }
    public function setDureeMois(?int $dureeMois): static { $this->dureeMois = $dureeMois; return $this; }

    /** @return Collection<int, Adherent> */
    public function getAdherents(): Collection { return $this->adherents; }

    public function __toString(): string
    {
        return sprintf('%s (%s)', $this->libelle, $this->getTypeLibelle());
    }
}
