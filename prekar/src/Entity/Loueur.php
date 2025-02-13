// src/Entity/Loueur.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="loueur")
*/
class Loueur
{
/**
* @ORM\Id
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

/**
* @ORM\Column(type="integer")
*/
private $montant;

/**
* @ORM\Column(type="string", length=55)
*/
private $rib;

// Relationship with `Utilisateur` is implied by `nomUtilisateur`

// Getters and Setters for each property...
}
