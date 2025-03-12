<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\AbstractPlatform;
<<<<<<< HEAD
use Doctrine\DBAL\Platforms\DB2Platform;
use Doctrine\Deprecations\Deprecation;
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Type that maps an SQL boolean to a PHP boolean.
 */
class BooleanType extends Type
{
    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
=======
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $platform->getBooleanTypeDeclarationSQL($column);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function convertToDatabaseValue($value, AbstractPlatform $platform)
=======
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $platform->convertBooleansToDatabaseValue($value);
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     *
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     * @param T $value
     *
     * @return (T is null ? null : bool)
     *
     * @template T
     */
<<<<<<< HEAD
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $platform->convertFromBoolean($value);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return Types::BOOLEAN;
    }

    /**
     * {@inheritDoc}
     */
    public function getBindingType()
    {
        return ParameterType::BOOLEAN;
    }

    /**
     * @deprecated
     *
     * @return bool
     */
    public function requiresSQLCommentHint(AbstractPlatform $platform)
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5509',
            '%s is deprecated.',
            __METHOD__,
        );

        // We require a commented boolean type in order to distinguish between
        // boolean and smallint as both (have to) map to the same native type.
        return $platform instanceof DB2Platform;
    }
=======
    public function getBindingType(): ParameterType
    {
        return ParameterType::BOOLEAN;
    }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
