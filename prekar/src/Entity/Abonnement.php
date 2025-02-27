<?php

namespace App\Entity;

use App\Repository\AbonnementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AbonnementRepository::class)]
class Abonnement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Utilisateur>
     */
    #[ORM\OneToMany(targetEntity: Utilisateur::class, mappedBy: 'abonnement')]
    private Collection $nom_Utilisateur;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateFin = null;

    public function __construct()
    {
        $this->nom_Utilisateur = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getNomUtilisateur(): Collection
    {
        return $this->nom_Utilisateur;
    }

    public function addNomUtilisateur(Utilisateur $nomUtilisateur): static
    {
        if (!$this->nom_Utilisateur->contains($nomUtilisateur)) {
            $this->nom_Utilisateur->add($nomUtilisateur);
            $nomUtilisateur->setAbonnement($this);
        }

        return $this;
    }

    public function removeNomUtilisateur(Utilisateur $nomUtilisateur): static
    {
        if ($this->nom_Utilisateur->removeElement($nomUtilisateur)) {
            // set the owning side to null (unless already changed)
            if ($nomUtilisateur->getAbonnement() === $this) {
                $nomUtilisateur->setAbonnement(null);
            }
        }

        return $this;
    }

    public function getIdAbonnement(): ?string
    {
        return $this->id_Abonnement;
    }

    public function setIdAbonnement(string $id_Abonnement): static
    {
        $this->id_Abonnement = $id_Abonnement;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }
}
