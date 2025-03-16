<?php

namespace App\Entity;

use App\Repository\JuristeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JuristeRepository::class)]
class Juriste extends Utilisateur
{
    /**
     * @var Collection<int, Location>
     */
    #[ORM\OneToMany(targetEntity: Location::class, mappedBy: 'juriste')]
    private Collection $locations;

    /**
     * @var Collection<int, Litige>
     */
    #[ORM\OneToMany(targetEntity: Litige::class, mappedBy: 'juriste')]
    private Collection $litiges;

    public function __construct()
    {
        parent::__construct();
        $this->locations = new ArrayCollection();
    }

    /**
     * @return Collection<int, Location>
     */
    public function getLocations(): Collection
    {
        return $this->locations;
    }

    public function addLocation(Location $location): static
    {
        if (!$this->locations->contains($location)) {
            $this->locations->add($location);
            $location->setJuriste($this);
        }

        return $this;
    }

    public function removeLocation(Location $location): static
    {
        if ($this->locations->removeElement($location)) {
            // set the owning side to null (unless already changed)
            if ($location->getJuriste() === $this) {
                $location->setJuriste(null);
            }
        }

        return $this;
    }
}
