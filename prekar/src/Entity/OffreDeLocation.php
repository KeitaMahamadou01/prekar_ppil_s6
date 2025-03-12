<?php

namespace App\Entity;

use App\Repository\OffreDeLocationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OffreDeLocationRepository::class)]
class OffreDeLocation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'id_OffreDeLocation', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Voiture $id_Voiture = null;

    /**
     * @var Collection<int, Emprunteur>
     */
    #[ORM\ManyToMany(targetEntity: Emprunteur::class, inversedBy: 'id_OffreDeLocation')]
    private Collection $nom_Utilisateur;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $debutDispo = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $finDispo = null;

    #[ORM\Column]
    private ?int $prixMin = null;

    #[ORM\Column]
    private ?bool $suspendue = null;

    #[ORM\Column(length: 255)]
    private ?string $garage = null;

    #[ORM\Column(length: 255)]
    private ?string $livraison = null;

    /**
     * @var Collection<int, Photo>
     */
    #[ORM\OneToMany(targetEntity: Photo::class, mappedBy: 'id_OffreDeLocation')]
    private Collection $id_Photo;

    /**
     * @var Collection<int, Location>
     */
    #[ORM\OneToMany(targetEntity: Location::class, mappedBy: 'id_OffreDeLocation')]
    private Collection $id_Location;

    #[ORM\ManyToOne(inversedBy: 'id_OffreDeLocation')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Administrateur $nom_Administrateur = null;

    /**
     * @var Collection<int, Favoris>
     */
    #[ORM\OneToMany(targetEntity: Favoris::class, mappedBy: 'offreDeLocation')]
    private Collection $favoris;

    public function __construct()
    {
        $this->nom_Utilisateur = new ArrayCollection();
        $this->id_Photo = new ArrayCollection();
        $this->id_Location = new ArrayCollection();
        $this->favoris = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdOffreDeLocation(): ?string
    {
        return $this->id_OffreDeLocation;
    }

    public function setIdOffreDeLocation(string $id_OffreDeLocation): static
    {
        $this->id_OffreDeLocation = $id_OffreDeLocation;

        return $this;
    }

    public function getIdVoiture(): ?Voiture
    {
        return $this->id_Voiture;
    }

    public function setIdVoiture(Voiture $id_Voiture): static
    {
        $this->id_Voiture = $id_Voiture;

        return $this;
    }

    /**
     * @return Collection<int, Emprunteur>
     */
    public function getNomUtilisateur(): Collection
    {
        return $this->nom_Utilisateur;
    }

    public function addNomUtilisateur(Emprunteur $nomUtilisateur): static
    {
        if (!$this->nom_Utilisateur->contains($nomUtilisateur)) {
            $this->nom_Utilisateur->add($nomUtilisateur);
        }

        return $this;
    }

    public function removeNomUtilisateur(Emprunteur $nomUtilisateur): static
    {
        $this->nom_Utilisateur->removeElement($nomUtilisateur);

        return $this;
    }

    public function getDebutDispo(): ?\DateTimeInterface
    {
        return $this->debutDispo;
    }

    public function setDebutDispo(\DateTimeInterface $debutDispo): static
    {
        $this->debutDispo = $debutDispo;

        return $this;
    }

    public function getFinDispo(): ?\DateTimeInterface
    {
        return $this->finDispo;
    }

    public function setFinDispo(\DateTimeInterface $finDispo): static
    {
        $this->finDispo = $finDispo;

        return $this;
    }

    public function getPrixMin(): ?int
    {
        return $this->prixMin;
    }

    public function setPrixMin(int $prixMin): static
    {
        $this->prixMin = $prixMin;

        return $this;
    }

    public function isSuspendue(): ?bool
    {
        return $this->suspendue;
    }

    public function setSuspendue(bool $suspendue): static
    {
        $this->suspendue = $suspendue;

        return $this;
    }

    public function getGarage(): ?string
    {
        return $this->garage;
    }

    public function setGarage(string $garage): static
    {
        $this->garage = $garage;

        return $this;
    }

    public function getLivraison(): ?string
    {
        return $this->livraison;
    }

    public function setLivraison(string $livraison): static
    {
        $this->livraison = $livraison;

        return $this;
    }

    /**
     * @return Collection<int, Photo>
     */
    public function getIdPhoto(): Collection
    {
        return $this->id_Photo;
    }

    public function addIdPhoto(Photo $idPhoto): static
    {
        if (!$this->id_Photo->contains($idPhoto)) {
            $this->id_Photo->add($idPhoto);
            $idPhoto->setIdOffreDeLocation($this);
        }

        return $this;
    }

    public function removeIdPhoto(Photo $idPhoto): static
    {
        if ($this->id_Photo->removeElement($idPhoto)) {
            // set the owning side to null (unless already changed)
            if ($idPhoto->getIdOffreDeLocation() === $this) {
                $idPhoto->setIdOffreDeLocation(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Location>
     */
    public function getIdLocation(): Collection
    {
        return $this->id_Location;
    }

    public function addIdLocation(Location $idLocation): static
    {
        if (!$this->id_Location->contains($idLocation)) {
            $this->id_Location->add($idLocation);
            $idLocation->setIdOffreDeLocation($this);
        }

        return $this;
    }

    public function removeIdLocation(Location $idLocation): static
    {
        if ($this->id_Location->removeElement($idLocation)) {
            // set the owning side to null (unless already changed)
            if ($idLocation->getIdOffreDeLocation() === $this) {
                $idLocation->setIdOffreDeLocation(null);
            }
        }

        return $this;
    }

    public function getNomAdministrateur(): ?Administrateur
    {
        return $this->nom_Administrateur;
    }

    public function setNomAdministrateur(?Administrateur $nom_Administrateur): static
    {
        $this->nom_Administrateur = $nom_Administrateur;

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
            $favori->setOffreDeLocation($this);
        }

        return $this;
    }

    public function removeFavori(Favoris $favori): static
    {
        if ($this->favoris->removeElement($favori)) {
            // set the owning side to null (unless already changed)
            if ($favori->getOffreDeLocation() === $this) {
                $favori->setOffreDeLocation(null);
            }
        }

        return $this;
    }
}
