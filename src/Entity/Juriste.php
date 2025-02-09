// src/Entity/Juriste.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
* @ORM\Entity
* @ORM\Table(name="juriste")
*/
class Juriste
{
/**
* @ORM\Id
* @ORM\Column(type="string", length=50)
*/
private $nomUtilisateur;

/**
* @ORM\Column(type="string", length=50)
*/
private $nom;

/**
* @ORM\Column(type="string", length=50)
*/
private $prenom;

/**
* @ORM\Column(type="string", length=50)
*/
private $email;

/**
* @ORM\Column(type="string", length=50)
*/
private $motDePasse;

/**
* @ORM\Column(type="string", length=50)
*/
private $sexe;

/**
* @ORM\Column(type="string", length=50)
*/
private $telephone;

/**
* @ORM\Column(type="string", length=50)
*/
private $adresse;

// Getters and Setters for each property...
}
