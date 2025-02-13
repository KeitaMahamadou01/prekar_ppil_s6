// src/Entity/Location.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="location")
*/
class Location
{
/**
* @ORM\Id
* @ORM\Column(type="integer")
* @ORM\GeneratedValue(strategy="AUTO")
*/
private $idLocation;

/**
* @ORM\Column(type="string", length=50)
*/
private $dateDebut;

/**
* @ORM\Column(type="string", length=50)
*/
private $dateFin;

/**
* @ORM\Column(type="float")
*/
private $tarif;

/**
* @ORM\Column(type="integer")
*/
private $kmParcourus;

/**
* @ORM\Column(type="integer")
*/
private $litige;

/**
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

/**
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur1;

/**
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur2;

/**
* @ORM\Column(type="integer")
*/
private $idOffreDeLocation;

// Getters and Setters for each property...
}
