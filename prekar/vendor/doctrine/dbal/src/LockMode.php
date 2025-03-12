<?php

<<<<<<< HEAD
namespace Doctrine\DBAL;

/**
 * Contains all DBAL LockModes.
 */
class LockMode
{
    public const NONE              = 0;
    public const OPTIMISTIC        = 1;
    public const PESSIMISTIC_READ  = 2;
    public const PESSIMISTIC_WRITE = 4;

    /**
     * Private constructor. This class cannot be instantiated.
     *
     * @codeCoverageIgnore
     */
    final private function __construct()
    {
    }
=======
declare(strict_types=1);

namespace Doctrine\DBAL;

/**
 * Contains all supported lock modes.
 */
enum LockMode
{
    case NONE;
    case OPTIMISTIC;
    case PESSIMISTIC_READ;
    case PESSIMISTIC_WRITE;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
