<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\PgSQL\Exception;

use Doctrine\DBAL\Driver\Exception;
use UnexpectedValueException;

use function sprintf;

final class UnexpectedValue extends UnexpectedValueException implements Exception
{
    public static function new(string $value, string $type): self
    {
        return new self(sprintf(
            'Unexpected value "%s" of type "%s" returned by Postgres',
            $value,
            $type,
        ));
    }

    /** @return null */
<<<<<<< HEAD
    public function getSQLState()
=======
    public function getSQLState(): string|null
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return null;
    }
}
