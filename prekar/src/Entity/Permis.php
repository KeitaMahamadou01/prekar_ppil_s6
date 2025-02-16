<?php

namespace App\Entity;

use App\Repository\PermisRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PermisRepository::class)]
class Permis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $num_permis = null;

    #[ORM\OneToOne(inversedBy: 'num_permis', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $nom_Utilisateur = null;

    #[ORM\Column(length: 255)]
    private ?string $etat = null;

    #[ORM\ManyToOne(inversedBy: 'num_permis')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Administrateur $nom_Administrateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumPermis(): ?string
    {
        return $this->num_permis;
    }

    public function setNumPermis(string $num_permis): static
    {
        $this->num_permis = $num_permis;

        return $this;
    }

    public function getNomUtilisateur(): ?Utilisateur
    {
        return $this->nom_Utilisateur;
    }

    public function setNomUtilisateur(Utilisateur $nom_Utilisateur): static
    {
        $this->nom_Utilisateur = $nom_Utilisateur;

        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(string $etat): static
    {
        $this->etat = $etat;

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
}
