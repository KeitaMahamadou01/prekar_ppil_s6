// src/Entity/Abonnement.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="abonnement")
*/
class Abonnement
{
/**
* @ORM\Id
* @ORM\Column(type="integer")
* @ORM\GeneratedValue(strategy="AUTO")
*/
private $idAbonnement;

/**
* @ORM\Column(type="string", length=50)
*/
private $type;

/**
* @ORM\Column(type="string", length=50)
*/
private $dateDebut;

/**
* @ORM\Column(type="string", length=50)
*/
private $dateFin;

// Getters and Setters for each property...
}
