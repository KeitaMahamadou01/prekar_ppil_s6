<?php

namespace App\Entity;

use App\Repository\FavorisRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FavorisRepository::class)]
class Favoris
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'favoris')]
    private ?Emprunteur $emprunteur = null;

    #[ORM\ManyToOne(inversedBy: 'favoris')]
    private ?OffreDeLocation $offreDeLocation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmprunteur(): ?Emprunteur
    {
        return $this->emprunteur;
    }

    public function setEmprunteur(?Emprunteur $emprunteur): static
    {
        $this->emprunteur = $emprunteur;

        return $this;
    }

    public function getOffreDeLocation(): ?OffreDeLocation
    {
        return $this->offreDeLocation;
    }

    public function setOffreDeLocation(?OffreDeLocation $offreDeLocation): static
    {
        $this->offreDeLocation = $offreDeLocation;

        return $this;
    }

}
