<?php

namespace App\Entity;

use App\Repository\LocationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LocationRepository::class)]
class Location
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'id_Location')]
    #[ORM\JoinColumn(nullable: false)]
    private ?OffreDeLocation $id_OffreDeLocation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull]

    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column]
    private ?int $tarif = null;

    #[ORM\Column]
    private ?int $kmParcourus = null;

    #[ORM\Column]
    private ?bool $litige = null;

    #[ORM\ManyToOne(inversedBy: 'id_Location')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Emprunteur $nom_Utilisateur = null;

    #[ORM\ManyToOne(inversedBy: 'locations')]
    private ?Juriste $juriste = null;

    /**
     * @var Collection<int, Litige>
     */
    #[ORM\OneToMany(targetEntity: Litige::class, mappedBy: 'location')]
    private Collection $litiges;

    #[ORM\Column]
    private ?bool $terminer = false;

    public function __construct()
    {
        $this->litiges = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdOffreDeLocation(): ?OffreDeLocation
    {
        return $this->id_OffreDeLocation;
    }

    public function setIdOffreDeLocation(?OffreDeLocation $id_OffreDeLocation): static
    {
        $this->id_OffreDeLocation = $id_OffreDeLocation;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getTarif(): ?int
    {
        return $this->tarif;
    }

    public function setTarif(int $tarif): static
    {
        $this->tarif = $tarif;

        return $this;
    }
    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context): void
    {
        if ($this->dateDebut && $this->dateFin && $this->dateDebut >= $this->dateFin) {
            $context->buildViolation('La date de début doit être antérieure à la date de fin.')
                ->atPath('dateDebut')
                ->addViolation();
        }
    }

    public function getKmParcourus(): ?int
    {
        return $this->kmParcourus;
    }

    public function setKmParcourus(int $kmParcourus): static
    {
        $this->kmParcourus = $kmParcourus;

        return $this;
    }

    public function isLitige(): ?bool
    {
        return $this->litige;
    }

    public function setLitige(bool $litige): static
    {
        $this->litige = $litige;

        return $this;
    }

    public function getNomUtilisateur(): ?Emprunteur
    {
        return $this->nom_Utilisateur;
    }

    public function setNomUtilisateur(?Emprunteur $nom_Utilisateur): static
    {
        $this->nom_Utilisateur = $nom_Utilisateur;

        return $this;
    }

    public function getNomJuriste(): ?Juriste
    {
        return $this->nom_Juriste;
    }

    public function setNomJuriste(?Juriste $nom_Juriste): static
    {
        $this->nom_Juriste = $nom_Juriste;

        return $this;
    }

    public function getJuriste(): ?Juriste
    {
        return $this->juriste;
    }

    public function setJuriste(?Juriste $juriste): static
    {
        $this->juriste = $juriste;

        return $this;
    }

    public function isTerminer(): ?bool
    {
        return $this->terminer;
    }

    public function setTerminer(bool $terminer): static
    {
        $this->terminer = $terminer;

        return $this;
    }
}
