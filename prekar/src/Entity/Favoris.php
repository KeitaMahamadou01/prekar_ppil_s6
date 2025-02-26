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
    private ?Loueur $loueur = null;

    #[ORM\ManyToOne(inversedBy: 'favoris')]
    private ?OffreDeLocation $offreDeLocation = null; // Remplacer Voiture par OffreDeLocation



    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLoueur(): ?Loueur
    {
        return $this->loueur;
    }

    public function setLoueur(?Loueur $loueur): static
    {
        $this->loueur = $loueur;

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
