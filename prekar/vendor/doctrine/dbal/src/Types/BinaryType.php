<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\AbstractPlatform;
<<<<<<< HEAD

use function assert;
use function fopen;
use function fseek;
use function fwrite;
use function is_resource;
use function is_string;
=======
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;

use function is_resource;
use function is_string;
use function stream_get_contents;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Type that maps ab SQL BINARY/VARBINARY to a PHP resource stream.
 */
class BinaryType extends Type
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
        return $platform->getBinaryTypeDeclarationSQL($column);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null) {
            return null;
        }

<<<<<<< HEAD
        if (is_string($value)) {
            $fp = fopen('php://temp', 'rb+');
            assert(is_resource($fp));
            fwrite($fp, $value);
            fseek($fp, 0);
            $value = $fp;
        }

        if (! is_resource($value)) {
            throw ConversionException::conversionFailed($value, Types::BINARY);
=======
        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        if (! is_string($value)) {
            throw ValueNotConvertible::new($value, Types::BINARY);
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
        return Types::BINARY;
    }

    /**
     * {@inheritDoc}
     */
    public function getBindingType()
=======
    public function getBindingType(): ParameterType
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return ParameterType::BINARY;
    }
}
