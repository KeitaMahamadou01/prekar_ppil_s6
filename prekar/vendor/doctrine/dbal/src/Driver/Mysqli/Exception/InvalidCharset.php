<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\Mysqli\Exception;

use Doctrine\DBAL\Driver\AbstractException;
use mysqli;
use mysqli_sql_exception;
use ReflectionProperty;

use function sprintf;

/** @internal */
final class InvalidCharset extends AbstractException
{
    public static function fromCharset(mysqli $connection, string $charset): self
    {
        return new self(
            sprintf('Failed to set charset "%s": %s', $charset, $connection->error),
            $connection->sqlstate,
            $connection->errno,
        );
    }

    public static function upcast(mysqli_sql_exception $exception, string $charset): self
    {
        $p = new ReflectionProperty(mysqli_sql_exception::class, 'sqlstate');
<<<<<<< HEAD
        $p->setAccessible(true);
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return new self(
            sprintf('Failed to set charset "%s": %s', $charset, $exception->getMessage()),
            $p->getValue($exception),
<<<<<<< HEAD
            (int) $exception->getCode(),
=======
            $exception->getCode(),
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            $exception,
        );
    }
}
