<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Platforms\SqlitePlatform;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

use function is_float;
use function is_int;

<<<<<<< HEAD
use const PHP_VERSION_ID;

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
/**
 * Type that maps an SQL DECIMAL to a PHP string.
 */
class DecimalType extends Type
{
    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function getName()
    {
        return Types::DECIMAL;
    }

    /**
     * {@inheritDoc}
     */
    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
=======
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $platform->getDecimalTypeDeclarationSQL($column);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        // Some drivers starting from PHP 8.1 can represent decimals as float/int
        // See also: https://github.com/doctrine/dbal/pull/4818
        if ((PHP_VERSION_ID >= 80100 || $platform instanceof SqlitePlatform) && (is_float($value) || is_int($value))) {
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?string
    {
        // Some drivers can represent decimals as float/int
        // See also: https://github.com/doctrine/dbal/pull/4818
        if (is_float($value) || is_int($value)) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            return (string) $value;
        }

        return $value;
    }
}
