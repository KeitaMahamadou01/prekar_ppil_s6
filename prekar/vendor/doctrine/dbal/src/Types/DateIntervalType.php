<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Types;

use DateInterval;
use Doctrine\DBAL\Platforms\AbstractPlatform;
<<<<<<< HEAD
use Doctrine\Deprecations\Deprecation;
=======
use Doctrine\DBAL\Types\Exception\InvalidFormat;
use Doctrine\DBAL\Types\Exception\InvalidType;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use Throwable;

use function substr;

/**
 * Type that maps interval string to a PHP DateInterval Object.
 */
class DateIntervalType extends Type
{
<<<<<<< HEAD
    public const FORMAT = '%RP%YY%MM%DDT%HH%IM%SS';
=======
    final public const FORMAT = '%RP%YY%MM%DDT%HH%IM%SS';
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function getName()
    {
        return Types::DATEINTERVAL;
    }

    /**
     * {@inheritDoc}
     */
    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
=======
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $column['length'] = 255;

        return $platform->getStringTypeDeclarationSQL($column);
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     *
=======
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
            return null;
        }

        if ($value instanceof DateInterval) {
            return $value->format(self::FORMAT);
        }

<<<<<<< HEAD
        throw ConversionException::conversionFailedInvalidType($value, $this->getName(), ['null', DateInterval::class]);
    }

    /**
     * {@inheritDoc}
     *
=======
        throw InvalidType::new($value, static::class, ['null', DateInterval::class]);
    }

    /**
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     * @param T $value
     *
     * @return (T is null ? null : DateInterval)
     *
     * @template T
     */
<<<<<<< HEAD
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?DateInterval
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null || $value instanceof DateInterval) {
            return $value;
        }

        $negative = false;

        if (isset($value[0]) && ($value[0] === '+' || $value[0] === '-')) {
            $negative = $value[0] === '-';
            $value    = substr($value, 1);
        }

        try {
            $interval = new DateInterval($value);

            if ($negative) {
                $interval->invert = 1;
            }

            return $interval;
        } catch (Throwable $exception) {
<<<<<<< HEAD
            throw ConversionException::conversionFailedFormat($value, $this->getName(), self::FORMAT, $exception);
        }
    }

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
            throw InvalidFormat::new($value, static::class, self::FORMAT, $exception);
        }
    }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
