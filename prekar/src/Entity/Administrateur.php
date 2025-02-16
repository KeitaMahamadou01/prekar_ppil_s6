<?php

namespace App\Entity;

use App\Repository\AdministrateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: AdministrateurRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_NOM_ADMINISTRATEUR', fields: ['nom_Administrateur'])]
class Administrateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $nom_Administrateur = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(nullable: true)]
    private ?int $commissionForfaitaire = null;

    #[ORM\Column(length: 255)]
    private ?string $sexe = null;

    #[ORM\Column(length: 255)]
    private ?string $telephone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    /**
     * @var Collection<int, Utilisateur>
     */
    #[ORM\ManyToMany(targetEntity: Utilisateur::class, inversedBy: 'nom_Administrateur')]
    private Collection $nom_Utilisateur;

    /**
     * @var Collection<int, Permis>
     */
    #[ORM\OneToMany(targetEntity: Permis::class, mappedBy: 'nom_Administrateur')]
    private Collection $num_permis;

    /**
     * @var Collection<int, OffreDeLocation>
     */
    #[ORM\OneToMany(targetEntity: OffreDeLocation::class, mappedBy: 'nom_Administrateur')]
    private Collection $id_OffreDeLocation;

    /**
     * @var Collection<int, Location>
     */
    #[ORM\OneToMany(targetEntity: Location::class, mappedBy: 'nom_Administrateur')]
    private Collection $id_Location;

    public function __construct()
    {
        $this->nom_Utilisateur = new ArrayCollection();
        $this->num_permis = new ArrayCollection();
        $this->id_OffreDeLocation = new ArrayCollection();
        $this->id_Location = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomAdministrateur(): ?string
    {
        return $this->nom_Administrateur;
    }

    public function setNomAdministrateur(string $nom_Administrateur): static
    {
        $this->nom_Administrateur = $nom_Administrateur;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->nom_Administrateur;
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getCommissionForfaitaire(): ?int
    {
        return $this->commissionForfaitaire;
    }

    public function setCommissionForfaitaire(?int $commissionForfaitaire): static
    {
        $this->commissionForfaitaire = $commissionForfaitaire;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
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
        }

        return $this;
    }

    public function removeNomUtilisateur(Utilisateur $nomUtilisateur): static
    {
        $this->nom_Utilisateur->removeElement($nomUtilisateur);

        return $this;
    }

    /**
     * @return Collection<int, Permis>
     */
    public function getNumPermis(): Collection
    {
        return $this->num_permis;
    }

    public function addNumPermi(Permis $numPermi): static
    {
        if (!$this->num_permis->contains($numPermi)) {
            $this->num_permis->add($numPermi);
            $numPermi->setNomAdministrateur($this);
        }

        return $this;
    }

    public function removeNumPermi(Permis $numPermi): static
    {
        if ($this->num_permis->removeElement($numPermi)) {
            // set the owning side to null (unless already changed)
            if ($numPermi->getNomAdministrateur() === $this) {
                $numPermi->setNomAdministrateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, OffreDeLocation>
     */
    public function getIdOffreDeLocation(): Collection
    {
        return $this->id_OffreDeLocation;
    }

    public function addIdOffreDeLocation(OffreDeLocation $idOffreDeLocation): static
    {
        if (!$this->id_OffreDeLocation->contains($idOffreDeLocation)) {
            $this->id_OffreDeLocation->add($idOffreDeLocation);
            $idOffreDeLocation->setNomAdministrateur($this);
        }

        return $this;
    }

    public function removeIdOffreDeLocation(OffreDeLocation $idOffreDeLocation): static
    {
        if ($this->id_OffreDeLocation->removeElement($idOffreDeLocation)) {
            // set the owning side to null (unless already changed)
            if ($idOffreDeLocation->getNomAdministrateur() === $this) {
                $idOffreDeLocation->setNomAdministrateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Location>
     */
    public function getIdLocation(): Collection
    {
        return $this->id_Location;
    }

    public function addIdLocation(Location $idLocation): static
    {
        if (!$this->id_Location->contains($idLocation)) {
            $this->id_Location->add($idLocation);
            $idLocation->setNomAdministrateur($this);
        }

        return $this;
    }

    public function removeIdLocation(Location $idLocation): static
    {
        if ($this->id_Location->removeElement($idLocation)) {
            // set the owning side to null (unless already changed)
            if ($idLocation->getNomAdministrateur() === $this) {
                $idLocation->setNomAdministrateur(null);
            }
        }

        return $this;
    }
}
