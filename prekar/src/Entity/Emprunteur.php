<?php

namespace App\Entity;

use App\Repository\EmprunteurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmprunteurRepository::class)]
class Emprunteur extends Utilisateur
{

    /**
     * @var Collection<int, OffreDeLocation>
     */
    #[ORM\ManyToMany(targetEntity: OffreDeLocation::class, mappedBy: 'nom_Utilisateur')]
    private Collection $id_OffreDeLocation;

    /**
     * @var Collection<int, Location>
     */
    #[ORM\OneToMany(targetEntity: Location::class, mappedBy: 'nom_Utilisateur')]
    private Collection $id_Location;

    public function __construct()
    {
        $this->id_OffreDeLocation = new ArrayCollection();
        $this->id_Location = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, OffreDeLocation>
     */
    public function getIdOffreDeLocation(): Collection
    {
        return $this->id_OffreDeLocation;
    }

    public function addIdOffreDeLocation(OffreDeLocation $idOffreDeLocation): static
    {
        if (!$this->id_OffreDeLocation->contains($idOffreDeLocation)) {
            $this->id_OffreDeLocation->add($idOffreDeLocation);
            $idOffreDeLocation->addNomUtilisateur($this);
        }

        return $this;
    }

    public function removeIdOffreDeLocation(OffreDeLocation $idOffreDeLocation): static
    {
        if ($this->id_OffreDeLocation->removeElement($idOffreDeLocation)) {
            $idOffreDeLocation->removeNomUtilisateur($this);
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
            $idLocation->setNomUtilisateur($this);
        }

        return $this;
    }

    public function removeIdLocation(Location $idLocation): static
    {
        if ($this->id_Location->removeElement($idLocation)) {
            // set the owning side to null (unless already changed)
            if ($idLocation->getNomUtilisateur() === $this) {
                $idLocation->setNomUtilisateur(null);
            }
        }

        return $this;
    }
}
