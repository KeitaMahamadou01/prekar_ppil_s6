<?php

<<<<<<< HEAD
namespace Doctrine\DBAL;

final class ArrayParameterType
=======
declare(strict_types=1);

namespace Doctrine\DBAL;

enum ArrayParameterType
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    /**
     * Represents an array of ints to be expanded by Doctrine SQL parsing.
     */
<<<<<<< HEAD
    public const INTEGER = ParameterType::INTEGER + Connection::ARRAY_PARAM_OFFSET;
=======
    case INTEGER;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents an array of strings to be expanded by Doctrine SQL parsing.
     */
<<<<<<< HEAD
    public const STRING = ParameterType::STRING + Connection::ARRAY_PARAM_OFFSET;
=======
    case STRING;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents an array of ascii strings to be expanded by Doctrine SQL parsing.
     */
<<<<<<< HEAD
    public const ASCII = ParameterType::ASCII + Connection::ARRAY_PARAM_OFFSET;
=======
    case ASCII;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Represents an array of ascii strings to be expanded by Doctrine SQL parsing.
     */
<<<<<<< HEAD
    public const BINARY = ParameterType::BINARY + Connection::ARRAY_PARAM_OFFSET;

    /**
     * @internal
     *
     * @phpstan-param self::* $type
     *
     * @phpstan-return ParameterType::INTEGER|ParameterType::STRING|ParameterType::ASCII|ParameterType::BINARY
     */
    public static function toElementParameterType(int $type): int
    {
        return $type - Connection::ARRAY_PARAM_OFFSET;
    }

    private function __construct()
    {
=======
    case BINARY;

    /** @internal */
    public static function toElementParameterType(self $type): ParameterType
    {
        return match ($type) {
            self::INTEGER => ParameterType::INTEGER,
            self::STRING => ParameterType::STRING,
            self::ASCII => ParameterType::ASCII,
            self::BINARY => ParameterType::BINARY,
        };
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
