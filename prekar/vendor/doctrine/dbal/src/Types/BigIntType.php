<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\AbstractPlatform;

<<<<<<< HEAD
/**
 * Type that maps a database BIGINT to a PHP string.
=======
use function assert;
use function is_int;
use function is_string;

use const PHP_INT_MAX;
use const PHP_INT_MIN;

/**
 * Type that attempts to map a database BIGINT to a PHP int.
 *
 * If the presented value is outside of PHP's integer range, the value is returned as-is (usually a string).
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
 */
class BigIntType extends Type implements PhpIntegerMappingType
{
    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function getName()
    {
        return Types::BIGINT;
    }

    /**
     * {@inheritDoc}
     */
    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
=======
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $platform->getBigIntTypeDeclarationSQL($column);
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
        return ParameterType::STRING;
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     *
     * @param T $value
     *
     * @return (T is null ? null : string)
     *
     * @template T
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        return $value === null ? null : (string) $value;
=======
     * @param T $value
     *
     * @return (T is null ? null : int|string)
     *
     * @template T
     */
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): int|string|null
    {
        if ($value === null || is_int($value)) {
            return $value;
        }

        assert(
            is_string($value),
            'DBAL assumes values outside of the integer range to be returned as string by the database driver.',
        );

        if (
            ($value > PHP_INT_MIN && $value < PHP_INT_MAX)
            || $value === (string) (int) $value
        ) {
            return (int) $value;
        }

        return $value;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
