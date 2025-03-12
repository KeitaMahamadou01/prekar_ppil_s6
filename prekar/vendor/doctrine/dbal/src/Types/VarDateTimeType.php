<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Types;

use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Platforms\AbstractPlatform;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Types;

use DateTime;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use Exception;

/**
 * Variable DateTime Type using DateTime::__construct() instead of DateTime::createFromFormat().
 *
 * This type has performance implications as it runs twice as long as the regular
 * {@see DateTimeType}, however in certain PostgreSQL configurations with
 * TIMESTAMP(n) columns where n > 0 it is necessary to use this type.
 */
class VarDateTimeType extends DateTimeType
{
    /**
<<<<<<< HEAD
     * {@inheritDoc}
     *
     * @param T $value
     *
     * @return (T is null ? null : DateTimeInterface)
     *
     * @template T
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
     * @param T $value
     *
     * @return (T is null ? null : DateTime)
     *
     * @template T
     */
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?DateTime
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null || $value instanceof DateTime) {
            return $value;
        }

        try {
            $dateTime = new DateTime($value);
        } catch (Exception $e) {
<<<<<<< HEAD
            throw ConversionException::conversionFailed($value, $this->getName(), $e);
=======
            throw ValueNotConvertible::new($value, DateTime::class, $e->getMessage(), $e);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        return $dateTime;
    }
}
