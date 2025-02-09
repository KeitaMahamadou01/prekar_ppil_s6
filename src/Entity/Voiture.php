// src/Entity/Voiture.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="voiture")
*/
class Voiture
{
/**
* @ORM\Id
* @ORM\Column(type="integer")
* @ORM\GeneratedValue(strategy="AUTO")
*/
private $idVoiture;

/**
* @ORM\Column(type="string", length=50)
*/
private $marque;

/**
* @ORM\Column(type="string", length=50)
*/
private $modele;

/**
* @ORM\Column(type="string", length=50)
*/
private $immatriculation;

/**
* @ORM\Column(type="integer")
*/
private $anneeMiseEnService;

/**
* @ORM\Column(type="integer")
*/
private $nbPlaces;

/**
* @ORM\Column(type="string", length=50)
*/
private $volumeCoffre;

/**
* @ORM\Column(type="string", length=50)
*/
private $typeEssence;

/**
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

// Getters and Setters for each property...
}
