<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use DateTimeImmutable;
use Doctrine\DBAL\Platforms\AbstractPlatform;
<<<<<<< HEAD
use Doctrine\Deprecations\Deprecation;
=======
use Doctrine\DBAL\Types\Exception\InvalidFormat;
use Doctrine\DBAL\Types\Exception\InvalidType;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use Exception;

/**
 * Immutable type of {@see DateTimeType}.
 */
<<<<<<< HEAD
class DateTimeImmutableType extends DateTimeType
=======
class DateTimeImmutableType extends Type implements PhpDateTimeMappingType
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function getName()
    {
        return Types::DATETIME_IMMUTABLE;
    }

    /**
     * {@inheritDoc}
     *
=======
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getDateTimeTypeDeclarationSQL($column);
    }

    /**
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     * @param T $value
     *
     * @return (T is null ? null : string)
     *
     * @template T
     */
<<<<<<< HEAD
    public function convertToDatabaseValue($value, AbstractPlatform $platform)
=======
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null) {
            return $value;
        }

        if ($value instanceof DateTimeImmutable) {
            return $value->format($platform->getDateTimeFormatString());
        }

<<<<<<< HEAD
        throw ConversionException::conversionFailedInvalidType(
            $value,
            $this->getName(),
=======
        throw InvalidType::new(
            $value,
            static::class,
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            ['null', DateTimeImmutable::class],
        );
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     *
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     * @param T $value
     *
     * @return (T is null ? null : DateTimeImmutable)
     *
     * @template T
     */
<<<<<<< HEAD
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?DateTimeImmutable
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null || $value instanceof DateTimeImmutable) {
            return $value;
        }

        $dateTime = DateTimeImmutable::createFromFormat($platform->getDateTimeFormatString(), $value);

        if ($dateTime !== false) {
            return $dateTime;
        }

        try {
            return new DateTimeImmutable($value);
        } catch (Exception $e) {
<<<<<<< HEAD
            throw ConversionException::conversionFailedFormat(
                $value,
                $this->getName(),
=======
            throw InvalidFormat::new(
                $value,
                static::class,
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
                $platform->getDateTimeFormatString(),
                $e,
            );
        }
    }
<<<<<<< HEAD

    /**
     * {@inheritDoc}
     *
     * @deprecated
     */
    public function requiresSQLCommentHint(AbstractPlatform $platform)
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5509',
            '%s is deprecated.',
            __METHOD__,
        );

        return true;
    }
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
