<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'id_Voiture')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Loueur $nom_Utilisateur = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    #[ORM\Column(length: 255)]
    private ?string $immatriculation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $anneeMiseEnService = null;

    #[ORM\Column]
    private ?int $nbPlaces = null;

    #[ORM\Column(nullable: true)]
    private ?int $volumeCoffre = null;

    #[ORM\Column(length: 255)]
    private ?string $typeEssence = null;

    #[ORM\Column]
    private ?int $kilometrage = null;

    /**
     * @var Collection<int, OffreDeLocation>
     */
    #[ORM\OneToMany(targetEntity: OffreDeLocation::class, mappedBy: 'voiture', cascade: ['remove'])]
    private Collection $OffreDeLocations;

    public function __construct()
    {
        $this->OffreDeLocations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdVoiture(): ?string
    {
        return $this->id_Voiture;
    }

    public function setIdVoiture(string $id_Voiture): static
    {
        $this->id_Voiture = $id_Voiture;

        return $this;
    }

    public function getNomUtilisateur(): ?Loueur
    {
        return $this->nom_Utilisateur;
    }

    public function setNomUtilisateur(?Loueur $nom_Utilisateur): static
    {
        $this->nom_Utilisateur = $nom_Utilisateur;

        return $this;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(string $immatriculation): static
    {
        $this->immatriculation = $immatriculation;

        return $this;
    }

    public function getAnneeMiseEnService(): ?\DateTimeInterface
    {
        return $this->anneeMiseEnService;
    }

    public function setAnneeMiseEnService(\DateTimeInterface $anneeMiseEnService): static
    {
        $this->anneeMiseEnService = $anneeMiseEnService;

        return $this;
    }

    public function getNbPlaces(): ?int
    {
        return $this->nbPlaces;
    }

    public function setNbPlaces(int $nbPlaces): static
    {
        $this->nbPlaces = $nbPlaces;

        return $this;
    }

    public function getVolumeCoffre(): ?int
    {
        return $this->volumeCoffre;
    }

    public function setVolumeCoffre(?int $volumeCoffre): static
    {
        $this->volumeCoffre = $volumeCoffre;

        return $this;
    }

    public function getTypeEssence(): ?string
    {
        return $this->typeEssence;
    }

    public function setTypeEssence(string $typeEssence): static
    {
        $this->typeEssence = $typeEssence;

        return $this;
    }

    public function getKilometrage(): ?int
    {
        return $this->kilometrage;
    }

    public function setKilometrage(int $kilometrage): static
    {
        $this->kilometrage = $kilometrage;

        return $this;
    }

    /**
     * @return Collection<int, OffreDeLocation>
     */
    public function getOffreDeLocations(): Collection
    {
        return $this->OffreDeLocations;
    }

    public function addOffreDeLocation(OffreDeLocation $offreDeLocation): static
    {
        if (!$this->OffreDeLocations->contains($offreDeLocation)) {
            $this->OffreDeLocations->add($offreDeLocation);
            $offreDeLocation->setVoiture($this);
        }

        return $this;
    }

    public function removeOffreDeLocation(OffreDeLocation $offreDeLocation): static
    {
        if ($this->OffreDeLocations->removeElement($offreDeLocation)) {
            // set the owning side to null (unless already changed)
            if ($offreDeLocation->getVoiture() === $this) {
                $offreDeLocation->setVoiture(null);
            }
        }

        return $this;
    }

}
