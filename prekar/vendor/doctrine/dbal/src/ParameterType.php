<?php

<<<<<<< HEAD
namespace Doctrine\DBAL;

/**
 * Contains statement parameter types.
 */
final class ParameterType
=======
declare(strict_types=1);

namespace Doctrine\DBAL;

/**
 * Statement parameter type.
 */
enum ParameterType
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    /**
     * Represents the SQL NULL data type.
     */
<<<<<<< HEAD
    public const NULL = 0;
=======
    case NULL;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents the SQL INTEGER data type.
     */
<<<<<<< HEAD
    public const INTEGER = 1;

    /**
     * Represents the SQL CHAR, VARCHAR, or other string data type.
     *
     * @see \PDO::PARAM_STR
     */
    public const STRING = 2;
=======
    case INTEGER;

    /**
     * Represents the SQL CHAR, VARCHAR, or other string data type.
     */
    case STRING;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents the SQL large object data type.
     */
<<<<<<< HEAD
    public const LARGE_OBJECT = 3;

    /**
     * Represents a boolean data type.
     *
     * @see \PDO::PARAM_BOOL
     */
    public const BOOLEAN = 5;
=======
    case LARGE_OBJECT;

    /**
     * Represents a boolean data type.
     */
    case BOOLEAN;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents a binary string data type.
     */
<<<<<<< HEAD
    public const BINARY = 16;
=======
    case BINARY;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents an ASCII string data type
     */
<<<<<<< HEAD
    public const ASCII = 17;

    /**
     * This class cannot be instantiated.
     *
     * @codeCoverageIgnore
     */
    private function __construct()
    {
    }
=======
    case ASCII;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
