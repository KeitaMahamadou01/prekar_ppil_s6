<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL;

/**
 * Contains portable column case conversions.
 */
<<<<<<< HEAD
final class ColumnCase
=======
enum ColumnCase
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    /**
     * Convert column names to upper case.
     */
<<<<<<< HEAD
    public const UPPER = 1;
=======
    case UPPER;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Convert column names to lower case.
     */
<<<<<<< HEAD
    public const LOWER = 2;

    /**
     * This class cannot be instantiated.
     *
     * @codeCoverageIgnore
     */
    private function __construct()
    {
    }
=======
    case LOWER;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
