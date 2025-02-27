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

    #[ORM\OneToOne(mappedBy: 'id_Voiture', cascade: ['persist', 'remove'])]
    private ?OffreDeLocation $id_OffreDeLocation = null;

    /**
     * @var Collection<int, Favoris>
     */
    #[ORM\OneToMany(targetEntity: Favoris::class, mappedBy: 'voiture')]
    private Collection $favoris;

    public function __construct()
    {
        $this->favoris = new ArrayCollection();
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

    public function getIdOffreDeLocation(): ?OffreDeLocation
    {
        return $this->id_OffreDeLocation;
    }

    public function setIdOffreDeLocation(OffreDeLocation $id_OffreDeLocation): static
    {
        // set the owning side of the relation if necessary
        if ($id_OffreDeLocation->getIdVoiture() !== $this) {
            $id_OffreDeLocation->setIdVoiture($this);
        }

        $this->id_OffreDeLocation = $id_OffreDeLocation;

        return $this;
    }

    /**
     * @return Collection<int, Favoris>
     */
    public function getFavoris(): Collection
    {
        return $this->favoris;
    }

    public function addFavori(Favoris $favori): static
    {
        if (!$this->favoris->contains($favori)) {
            $this->favoris->add($favori);
            $favori->setVoiture($this);
        }

        return $this;
    }

    public function removeFavori(Favoris $favori): static
    {
        if ($this->favoris->removeElement($favori)) {
            // set the owning side to null (unless already changed)
            if ($favori->getVoiture() === $this) {
                $favori->setVoiture(null);
            }
        }

        return $this;
    }
}
