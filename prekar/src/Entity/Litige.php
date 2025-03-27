<?php

namespace App\Entity;

use App\Repository\LitigeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LitigeRepository::class)]
class Litige
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $texteExplicatif = null;

    #[ORM\ManyToOne(inversedBy: 'litiges')]
    private ?Juriste $juriste = null;

    #[ORM\ManyToOne(inversedBy: 'litiges')]
    private ?Location $location = null;

    #[ORM\Column(nullable: true)]
    private ?bool $regler = null;

    public function __construct()
    {

    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJuriste(): ?Juriste
    {
        return $this->juriste;
    }

    public function setJuriste(?Juriste $juriste): static
    {
        $this->juriste = $juriste;

        return $this;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;

        return $this;
    }
    public function getTexteExplicatif(): ?string
    {
        return $this->texteExplicatif;
    }

    public function setTexteExplicatif(?string $texteExplicatif): self
    {
        $this->texteExplicatif = $texteExplicatif;
        return $this;
    }

    public function isRegler(): ?bool
    {
        return $this->regler;
    }

    public function setRegler(?bool $regler): static
    {
        $this->regler = $regler;

        return $this;
    }
}
