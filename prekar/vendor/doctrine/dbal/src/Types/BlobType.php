<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\AbstractPlatform;
<<<<<<< HEAD
=======
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

use function assert;
use function fopen;
use function fseek;
use function fwrite;
use function is_resource;
use function is_string;

/**
 * Type that maps an SQL BLOB to a PHP resource stream.
 */
class BlobType extends Type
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
        return $platform->getBlobTypeDeclarationSQL($column);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            $fp = fopen('php://temp', 'rb+');
            assert(is_resource($fp));
            fwrite($fp, $value);
            fseek($fp, 0);
            $value = $fp;
        }

        if (! is_resource($value)) {
<<<<<<< HEAD
            throw ConversionException::conversionFailed($value, Types::BLOB);
=======
            throw ValueNotConvertible::new($value, Types::BLOB);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        return $value;
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return Types::BLOB;
    }

    /**
     * {@inheritDoc}
     */
    public function getBindingType()
=======
    public function getBindingType(): ParameterType
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return ParameterType::LARGE_OBJECT;
    }
}
