<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Query\ForUpdate;

<<<<<<< HEAD
final class ConflictResolutionMode
=======
enum ConflictResolutionMode
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    /**
     * Wait for the row to be unlocked
     */
<<<<<<< HEAD
    public const ORDINARY = 0;
=======
    case ORDINARY;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Skip the row if it is locked
     */
<<<<<<< HEAD
    public const SKIP_LOCKED = 1;

    /**
     * This class cannot be instantiated.
     *
     * @codeCoverageIgnore
     */
    private function __construct()
    {
    }
=======
    case SKIP_LOCKED;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
