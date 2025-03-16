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
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?\App\Entity\Utilisateur $nom_Utilisateur = null;

    #[ORM\Column(length: 255)]
    private ?string $etat = null;

    // Nouveau champ pour la photo du permis
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\ManyToOne(inversedBy: 'permis')]
    private ?Administrateur $administrateur = null;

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

    public function getNomUtilisateur(): ?\App\Entity\Utilisateur
    {
        return $this->nom_Utilisateur;
    }

    public function setNomUtilisateur(\App\Entity\Utilisateur $nom_Utilisateur): static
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

    // Getter et setter pour la photo
    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;
        return $this;
    }

    public function getAdministrateur(): ?Administrateur
    {
        return $this->administrateur;
    }

    public function setAdministrateur(?Administrateur $administrateur): static
    {
        $this->administrateur = $administrateur;

        return $this;
    }
}
