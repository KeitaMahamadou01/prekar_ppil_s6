<?php

namespace App\Entity;

use App\Repository\PhotoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PhotoRepository::class)]
class Photo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'id_Photo')]
    #[ORM\JoinColumn(nullable: false)]
    private ?OffreDeLocation $id_OffreDeLocation = null;

    #[ORM\Column(length: 255)]
    private ?string $chemin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdPhoto(): ?string
    {
        return $this->id_Photo;
    }

    public function setIdPhoto(string $id_Photo): static
    {
        $this->id_Photo = $id_Photo;

        return $this;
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

    public function getChemin(): ?string
    {
        return $this->chemin;
    }

    public function setChemin(string $chemin): static
    {
        $this->chemin = $chemin;

        return $this;
    }
}
