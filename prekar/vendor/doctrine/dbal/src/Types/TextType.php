<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;

use function is_resource;
use function stream_get_contents;

/**
 * Type that maps an SQL CLOB to a PHP string.
 */
class TextType extends Type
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
        return $platform->getClobTypeDeclarationSQL($column);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        return is_resource($value) ? stream_get_contents($value) : $value;
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return Types::TEXT;
    }
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
    {
        return is_resource($value) ? stream_get_contents($value) : $value;
    }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
