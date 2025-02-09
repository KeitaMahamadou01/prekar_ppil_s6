// src/Entity/Favoris.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="favoris")
*/
class Favoris
{
/**
* @ORM\Id
* @ORM\Column(type="integer")
*/
private $idOffreDeLocation;

/**
* @ORM\Id
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

// Getters and Setters for each property...
}
