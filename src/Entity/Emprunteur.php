// src/Entity/Emprunteur.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="emprunteur")
*/
class Emprunteur
{
/**
* @ORM\Id
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

// Relationship with `Utilisateur` is already implied by the `nomUtilisateur` primary key

// Getters and Setters for each property...
}
