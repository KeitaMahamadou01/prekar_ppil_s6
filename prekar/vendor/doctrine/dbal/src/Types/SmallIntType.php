<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\AbstractPlatform;

/**
 * Type that maps a database SMALLINT to a PHP integer.
 */
class SmallIntType extends Type implements PhpIntegerMappingType
{
    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function getName()
    {
        return Types::SMALLINT;
    }

    /**
     * {@inheritDoc}
     */
    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
=======
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $platform->getSmallIntTypeDeclarationSQL($column);
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     *
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     * @param T $value
     *
     * @return (T is null ? null : int)
     *
     * @template T
     */
<<<<<<< HEAD
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $value === null ? null : (int) $value;
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function getBindingType()
=======
    public function getBindingType(): ParameterType
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return ParameterType::INTEGER;
    }
}
