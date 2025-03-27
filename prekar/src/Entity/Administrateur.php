<?php

namespace App\Entity;

use App\Repository\AdministrateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdministrateurRepository::class)]
class Administrateur extends Utilisateur
{
    /**
     * @var Collection<int, Permis>
     */
    #[ORM\OneToMany(targetEntity: Permis::class, mappedBy: 'administrateur')]
    private Collection $permis;

    /**
     * @var Collection<int, OffreDeLocation>
     */
    #[ORM\OneToMany(targetEntity: OffreDeLocation::class, mappedBy: 'administrateur')]
    private Collection $offres;

    public function __construct()
    {
        parent::__construct();
        $this->permis = new ArrayCollection();
        $this->offres = new ArrayCollection();
    }

    /**
     * @return Collection<int, Permis>
     */
    public function getPermis(): Collection
    {
        return $this->permis;
    }

    public function addPermis(Permis $permis): static
    {
        if (!$this->permis->contains($permis)) {
            $this->permis->add($permis);
            $permis->setAdministrateur($this);
        }

        return $this;
    }

    public function removePermis(Permis $permis): static
    {
        if ($this->permis->removeElement($permis)) {
            // set the owning side to null (unless already changed)
            if ($permis->getAdministrateur() === $this) {
                $permis->setAdministrateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, OffreDeLocation>
     */
    public function getOffres(): Collection
    {
        return $this->offres;
    }

    public function addOffre(OffreDeLocation $offre): static
    {
        if (!$this->offres->contains($offre)) {
            $this->offres->add($offre);
            $offre->setAdministrateur($this);
        }

        return $this;
    }

    public function removeOffre(OffreDeLocation $offre): static
    {
        if ($this->offres->removeElement($offre)) {
            // set the owning side to null (unless already changed)
            if ($offre->getAdministrateur() === $this) {
                $offre->setAdministrateur(null);
            }
        }

        return $this;
    }
}
