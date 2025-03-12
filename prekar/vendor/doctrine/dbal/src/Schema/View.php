<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Schema;

/**
 * Representation of a Database View.
 */
class View extends AbstractAsset
{
<<<<<<< HEAD
    /** @var string */
    private $sql;

    /**
     * @param string $name
     * @param string $sql
     */
    public function __construct($name, $sql)
    {
        $this->_setName($name);
        $this->sql = $sql;
    }

    /** @return string */
    public function getSql()
=======
    public function __construct(string $name, private readonly string $sql)
    {
        $this->_setName($name);
    }

    public function getSql(): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->sql;
    }
}
