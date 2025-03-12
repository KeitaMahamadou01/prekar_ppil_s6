<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\Deprecations\Deprecation;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\SerializationFailed;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use JsonException;

use function is_resource;
use function json_decode;
use function json_encode;
use function stream_get_contents;

use const JSON_PRESERVE_ZERO_FRACTION;
use const JSON_THROW_ON_ERROR;

/**
 * Type generating json objects values
 */
class JsonType extends Type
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
        return $platform->getJsonTypeDeclarationSQL($column);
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

        try {
            return json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
        } catch (JsonException $e) {
<<<<<<< HEAD
            throw ConversionException::conversionFailedSerialization($value, 'json', $e->getMessage(), $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
=======
            throw SerializationFailed::new($value, 'json', $e->getMessage(), $e);
        }
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        try {
            return json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
<<<<<<< HEAD
            throw ConversionException::conversionFailed($value, $this->getName(), $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return Types::JSON;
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

        return ! $platform->hasNativeJsonType();
    }
=======
            throw ValueNotConvertible::new($value, 'json', $e->getMessage(), $e);
        }
    }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
