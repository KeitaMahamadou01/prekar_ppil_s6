// src/Entity/Souscrit.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="souscrit")
*/
class Souscrit
{
/**
* @ORM\Id
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

/**
* @ORM\Id
* @ORM\Column(type="integer")
*/
private $idAbonnement;

// Getters and Setters for each property...
}
