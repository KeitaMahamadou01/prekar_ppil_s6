// src/Entity/OffreDeLocation.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="offre_de_location")
*/
class OffreDeLocation
{
/**
* @ORM\Id
* @ORM\Column(type="integer")
* @ORM\GeneratedValue(strategy="AUTO")
*/
private $idOffreDeLocation;

/**
* @ORM\Column(type="date")
*/
private $debutDispo;

/**
* @ORM\Column(type="string", length=50)
*/
private $finDispo;

/**
* @ORM\Column(type="integer")
*/
private $prixMin;

/**
* @ORM\Column(type="integer")
*/
private $suspendue;

/**
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

/**
* @ORM\Column(type="integer")
*/
private $idVoiture;

// Getters and Setters for each property...
}
