<?php

namespace App\Entity;

use App\Repository\LoueurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LoueurRepository::class)]
class Loueur extends Utilisateur
{

    #[ORM\Column]
    private ?int $montant = null;

    #[ORM\Column(length: 255)]
    private ?string $rib = null;

    /**
     * @var Collection<int, Voiture>
     */
    #[ORM\OneToMany(targetEntity: Voiture::class, mappedBy: 'nom_Utilisateur')]
    private Collection $id_Voiture;

    public function __construct()
    {
        $this->id_Voiture = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMontant(): ?int
    {
        return $this->montant;
    }

    public function setMontant(int $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getRib(): ?string
    {
        return $this->rib;
    }

    public function setRib(string $rib): static
    {
        $this->rib = $rib;

        return $this;
    }

    /**
     * @return Collection<int, Voiture>
     */
    public function getIdVoiture(): Collection
    {
        return $this->id_Voiture;
    }

    public function addIdVoiture(Voiture $idVoiture): static
    {
        if (!$this->id_Voiture->contains($idVoiture)) {
            $this->id_Voiture->add($idVoiture);
            $idVoiture->setNomUtilisateur($this);
        }

        return $this;
    }

    public function removeIdVoiture(Voiture $idVoiture): static
    {
        if ($this->id_Voiture->removeElement($idVoiture)) {
            // set the owning side to null (unless already changed)
            if ($idVoiture->getNomUtilisateur() === $this) {
                $idVoiture->setNomUtilisateur(null);
            }
        }

        return $this;
    }

}
